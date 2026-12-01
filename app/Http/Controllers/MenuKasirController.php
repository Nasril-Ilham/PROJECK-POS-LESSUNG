<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientPaymentException;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use InvalidArgumentException;

class MenuKasirController extends Controller
{
    public function __invoke(): View
    {
        $menus = Menu::query()
            ->tersedia()
            ->orderBy('nama_menu')
            ->get(['id_menu', 'nama_menu', 'kategori', 'deskripsi', 'harga', 'foto']);

        return view('menu-kasir.menu', [
            'menus' => $menus,
            'categories' => $menus->pluck('kategori')->unique()->sort()->values(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:100'],
            'payment_method' => ['required', Rule::in([Order::BAYAR_CASH, Order::BAYAR_QRIS])],
            'order_status' => ['required', Rule::in([Order::STATUS_DIPROSES, Order::STATUS_SELESAI])],
            'cash_received' => [
                'exclude_unless:payment_method,Cash',
                'required_if:payment_method,Cash',
                'integer',
                'min:0',
            ],
            'items' => ['required', 'array', 'min:1'],
            'items.*' => ['required', 'array:id_menu,quantity'],
            'items.*.id_menu' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('menus', 'id_menu')->where('status_tersedia', true),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ], [
            'cash_received.required_if' => 'Masukkan jumlah uang yang diterima.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
            'order_status.in' => 'Status pesanan tidak valid.',
            'items.required' => 'Tambahkan minimal satu menu ke pesanan.',
            'items.min' => 'Tambahkan minimal satu menu ke pesanan.',
            'items.*.id_menu.exists' => 'Menu tidak tersedia atau sudah tidak aktif.',
        ]);

        $items = collect($validated['items'])
            ->mapWithKeys(fn (array $item): array => [
                (int) $item['id_menu'] => (int) $item['quantity'],
            ])
            ->all();

        try {
            $order = Order::buatTransaksi(
                $request->user(),
                $items,
                $validated['payment_method'],
                isset($validated['cash_received']) ? (int) $validated['cash_received'] : null,
                $validated['customer_name'] ?? null,
                $validated['order_status'],
            );
        } catch (InsufficientPaymentException) {
            throw ValidationException::withMessages([
                'cash_received' => 'Uang yang diterima kurang dari total pembayaran.',
            ]);
        } catch (InvalidArgumentException) {
            throw ValidationException::withMessages([
                'items' => 'Menu tidak tersedia atau sudah tidak aktif.',
            ]);
        }

        return response()->json([
            'message' => 'Pesanan berhasil disimpan.',
            'order' => [
                'kode_order' => $order->kode_order,
                'nama_pelanggan' => $order->nama_pelanggan,
                'waktu_order' => $order->waktu_order->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i'),
                'subtotal' => $order->subtotal,
                'total_bayar' => $order->total_bayar,
                'uang_bayar' => $order->uang_bayar,
                'kembalian' => $order->kembalian,
                'metode_bayar' => $order->metode_bayar,
                'status_order' => $order->status_order,
                'items' => $order->orderItems->map(fn (OrderItem $item): array => [
                    'nama_menu' => $item->menu->nama_menu,
                    'qty' => $item->qty,
                    'harga_satuan' => $item->harga_satuan,
                    'subtotal_item' => $item->subtotal_item,
                ])->values(),
            ],
        ], 201);
    }
}
