<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Seeder;

class OrderItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'kode_order' => 'LSG-SEED-ORDER-001',
                'nama_menu' => 'Americano',
                'qty' => 1,
            ],
            [
                'kode_order' => 'LSG-SEED-ORDER-002',
                'nama_menu' => 'V60',
                'qty' => 1,
            ],
        ];

        foreach ($items as $itemData) {
            $order = Order::query()
                ->where('kode_order', $itemData['kode_order'])
                ->firstOrFail();
            $menu = Menu::query()
                ->where('nama_menu', $itemData['nama_menu'])
                ->firstOrFail();

            $orderItem = OrderItem::firstOrNew([
                'id_order' => $order->id_order,
                'id_menu' => $menu->id_menu,
            ]);
            $orderItem->qty = $itemData['qty'];
            $orderItem->harga_satuan = $menu->harga;
            $orderItem->save();

            $order->refresh()->hitungTotal();
            $uangBayar = $order->metode_bayar === Order::BAYAR_CASH
                ? max(20_000, $order->total_bayar)
                : null;

            $order->prosesPembayaran($uangBayar)->save();
        }
    }
}
