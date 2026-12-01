<?php

namespace App\Models;

use App\Exceptions\InsufficientPaymentException;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

// subtotal, total_bayar, kembalian, status_order diatur lewat method, bukan mass-assignment
#[Fillable(['kode_order', 'id_user', 'nama_pelanggan', 'waktu_order', 'metode_bayar', 'uang_bayar'])]
class Order extends Model
{
    public const BAYAR_CASH = 'Cash';

    public const BAYAR_QRIS = 'QRIS';

    public const STATUS_DIPROSES = 'Diproses';

    public const STATUS_SELESAI = 'Selesai';

    protected $table = 'orders';

    protected $primaryKey = 'id_order';

    protected $attributes = [
        'subtotal' => 0,
        'total_bayar' => 0,
        'uang_bayar' => 0,
        'kembalian' => 0,
        'status_order' => self::STATUS_DIPROSES,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'waktu_order' => 'datetime',
            'subtotal' => 'integer',
            'total_bayar' => 'integer',
            'uang_bayar' => 'integer',
            'kembalian' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            $order->kode_order ??= self::generateKodeOrder();
            $order->waktu_order ??= now();
        });
    }

    // ---------- Relasi ----------

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'id_order', 'id_order');
    }

    // ---------- Scope ----------

    public function scopeDiproses(Builder $query): Builder
    {
        return $query->where('status_order', self::STATUS_DIPROSES);
    }

    public function scopeSelesai(Builder $query): Builder
    {
        return $query->where('status_order', self::STATUS_SELESAI);
    }

    // ---------- Helper ----------

    public static function generateKodeOrder(): string
    {
        // Contoh: LSG-261130143005-A7K2
        return 'LSG-'.now()->format('ymdHis').'-'.Str::upper(Str::random(4));
    }

    /** Hitung subtotal & total_bayar dari snapshot subtotal_item (belum disimpan). */
    public function hitungTotal(): static
    {
        $this->subtotal = (int) $this->orderItems()->sum('subtotal_item');
        $this->total_bayar = $this->subtotal; // tambahkan pajak/diskon di sini bila nanti dibutuhkan

        return $this;
    }

    /** Kembalian untuk Cash: uang_bayar - total_bayar. QRIS selalu 0. */
    public function hitungKembalian(): int
    {
        if ($this->metode_bayar !== self::BAYAR_CASH) {
            return 0;
        }

        return max(0, (int) $this->uang_bayar - (int) $this->total_bayar);
    }

    /** Set uang_bayar & kembalian sesuai metode bayar (belum disimpan). */
    public function prosesPembayaran(?int $uangBayar = null): static
    {
        if ($this->metode_bayar === self::BAYAR_CASH) {
            if ($uangBayar === null || $uangBayar < $this->total_bayar) {
                throw new InsufficientPaymentException('Uang bayar kurang dari total bayar.');
            }
            $this->uang_bayar = $uangBayar;
        } else {
            $this->uang_bayar = $this->total_bayar; // QRIS dibayar pas
        }

        $this->kembalian = $this->hitungKembalian();

        return $this;
    }

    public function isSelesai(): bool
    {
        return $this->status_order === self::STATUS_SELESAI;
    }

    /** Ubah status Diproses -> Selesai. */
    public function tandaiSelesai(): bool
    {
        if ($this->isSelesai()) {
            return true;
        }

        $this->status_order = self::STATUS_SELESAI;

        return $this->save();
    }

    /**
     * Buat transaksi lengkap dalam satu DB transaction.
     *
     * @param  array<int,int>  $items  [id_menu => qty]
     */
    public static function buatTransaksi(
        User $kasir,
        array $items,
        string $metodeBayar,
        ?int $uangBayar = null,
        ?string $namaPelanggan = null,
        string $statusOrder = self::STATUS_DIPROSES,
    ): self {
        if (empty($items)) {
            throw new InvalidArgumentException('Order minimal berisi 1 item.');
        }

        if (! in_array($metodeBayar, [self::BAYAR_CASH, self::BAYAR_QRIS], true)) {
            throw new InvalidArgumentException('Metode bayar harus Cash atau QRIS.');
        }

        if (! in_array($statusOrder, [self::STATUS_DIPROSES, self::STATUS_SELESAI], true)) {
            throw new InvalidArgumentException('Status order tidak valid.');
        }

        return DB::transaction(function () use ($kasir, $items, $metodeBayar, $uangBayar, $namaPelanggan, $statusOrder) {
            $order = self::create([
                'id_user' => $kasir->id_user,
                'nama_pelanggan' => $namaPelanggan,
                'metode_bayar' => $metodeBayar,
            ]);

            $menus = Menu::tersedia()
                ->whereIn('id_menu', array_keys($items))
                ->lockForUpdate()
                ->get()
                ->keyBy('id_menu');

            foreach ($items as $idMenu => $qty) {
                $menu = $menus->get($idMenu)
                    ?? throw new InvalidArgumentException("Menu #{$idMenu} tidak tersedia.");

                $order->orderItems()->save(OrderItem::dariMenu($menu, (int) $qty));
            }

            $order->status_order = $statusOrder;
            $order->hitungTotal()->prosesPembayaran($uangBayar)->save();

            return $order->load('orderItems.menu', 'user');
        });
    }
}
