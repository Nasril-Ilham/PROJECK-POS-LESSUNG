<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $kasir = User::query()
            ->where('username_or_email', 'kasir')
            ->where('role', User::ROLE_KASIR)
            ->firstOrFail();

        $orders = [
            [
                'kode_order' => 'LSG-SEED-ORDER-001',
                'nama_pelanggan' => 'Pelanggan Umum',
                'waktu_order' => now()->subHours(2),
                'metode_bayar' => Order::BAYAR_CASH,
                'uang_bayar' => 20_000,
                'status_order' => Order::STATUS_SELESAI,
            ],
            [
                'kode_order' => 'LSG-SEED-ORDER-002',
                'nama_pelanggan' => 'Pelanggan QRIS',
                'waktu_order' => now()->subHour(),
                'metode_bayar' => Order::BAYAR_QRIS,
                'uang_bayar' => 0,
                'status_order' => Order::STATUS_DIPROSES,
            ],
        ];

        foreach ($orders as $orderData) {
            $order = Order::firstOrNew(['kode_order' => $orderData['kode_order']]);
            $order->id_user = $kasir->id_user;
            $order->nama_pelanggan = $orderData['nama_pelanggan'];
            $order->waktu_order = $orderData['waktu_order'];
            $order->metode_bayar = $orderData['metode_bayar'];
            $order->subtotal = 0;
            $order->total_bayar = 0;
            $order->uang_bayar = $orderData['uang_bayar'];
            $order->kembalian = 0;
            $order->status_order = $orderData['status_order'];
            $order->save();
        }
    }
}
