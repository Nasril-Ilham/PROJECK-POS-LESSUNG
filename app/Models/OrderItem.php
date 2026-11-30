<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use InvalidArgumentException;

// subtotal_item sengaja tidak fillable: selalu dihitung otomatis
#[Fillable(['id_order', 'id_menu', 'qty', 'harga_satuan'])]
class OrderItem extends Model
{
    protected $table = 'order_items';
    protected $primaryKey = 'id_detail';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'harga_satuan' => 'integer',
            'subtotal_item' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (OrderItem $item) {
            // Snapshot harga hanya diambil sekali; perubahan harga menu tidak memengaruhi riwayat
            if ($item->harga_satuan === null && $item->id_menu) {
                $item->harga_satuan = Menu::findOrFail($item->id_menu)->harga;
            }

            $item->subtotal_item = $item->hitungSubtotalItem();
        });
    }

    public static function dariMenu(Menu $menu, int $qty): self
    {
        if ($qty < 1) {
            throw new InvalidArgumentException('Qty minimal 1.');
        }

        return new self([
            'id_menu' => $menu->id_menu,
            'qty' => $qty,
            'harga_satuan' => $menu->harga,
        ]);
    }

    public function hitungSubtotalItem(): int
    {
        return (int) $this->qty * (int) $this->harga_satuan;
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'id_order', 'id_order');
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'id_menu', 'id_menu');
    }
}
