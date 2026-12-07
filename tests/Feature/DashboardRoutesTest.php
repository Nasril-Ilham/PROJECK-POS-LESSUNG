<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_today_payment_totals_and_excludes_older_orders(): void
    {
        $this->travelTo(Carbon::parse('2026-12-15 12:00:00', 'Asia/Jakarta'));

        $user = User::factory()->admin()->create();
        $today = now('Asia/Jakarta');
        $orders = [
            [
                'kode_order' => 'LSG-TEST-CASH',
                'nama_pelanggan' => 'Pelanggan Tunai',
                'waktu_order' => $today->copy()->setTime(9, 0)->utc(),
                'metode_bayar' => Order::BAYAR_CASH,
                'total_bayar' => 120_000,
            ],
            [
                'kode_order' => 'LSG-TEST-QRIS',
                'nama_pelanggan' => 'Pelanggan QRIS',
                'waktu_order' => $today->copy()->setTime(10, 0)->utc(),
                'metode_bayar' => Order::BAYAR_QRIS,
                'total_bayar' => 80_000,
            ],
            [
                'kode_order' => 'LSG-TEST-MONTH',
                'nama_pelanggan' => 'Transaksi Bulan Ini',
                'waktu_order' => $today->copy()->subDay()->setTime(23, 0)->utc(),
                'metode_bayar' => Order::BAYAR_CASH,
                'total_bayar' => 40_000,
            ],
            [
                'kode_order' => 'LSG-TEST-OLD',
                'nama_pelanggan' => 'Transaksi Bulan Lalu',
                'waktu_order' => $today->copy()->subMonthNoOverflow()->setTime(23, 0)->utc(),
                'metode_bayar' => Order::BAYAR_CASH,
                'total_bayar' => 999_999,
            ],
        ];

        foreach ($orders as $orderData) {
            $totalBayar = $orderData['total_bayar'];
            unset($orderData['total_bayar']);

            $order = Order::create([
                ...$orderData,
                'id_user' => $user->id_user,
            ]);
            $order->total_bayar = $totalBayar;
            $order->save();
        }

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Ringkasan Transaksi')
            ->assertSee('Pendapatan Bulan Ini')
            ->assertSee('Desember 2026')
            ->assertSee('Rp 240.000')
            ->assertSee('3 transaksi')
            ->assertSee('Rp 200.000')
            ->assertSee('Rp 120.000')
            ->assertSee('Rp 80.000')
            ->assertSee('2 transaksi tercatat hari ini')
            ->assertSee('Pelanggan QRIS')
            ->assertDontSee('Transaksi Bulan Ini')
            ->assertDontSee('Transaksi Bulan Lalu')
            ->assertDontSee('Rp 999.999');
    }

    public function test_homepage_shows_an_empty_state_when_there_are_no_transactions_today(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Rp 0')
            ->assertSee('Belum ada transaksi hari ini.');
    }
}
