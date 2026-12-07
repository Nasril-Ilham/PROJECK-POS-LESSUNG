<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RiwayatRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_history_page_searches_orders_and_shows_printable_receipt_details(): void
    {
        $this->travelTo(Carbon::parse('2026-12-01 14:00:00', 'Asia/Jakarta'));

        $user = User::factory()->admin()->create();
        $menu = Menu::create([
            'nama_menu' => 'Es Kopi Aren',
            'kategori' => 'Kopi',
            'harga' => 25_000,
            'status_tersedia' => true,
        ]);
        $today = now('Asia/Jakarta');
        $order = Order::create([
            'kode_order' => 'LSG-HISTORY-ABC',
            'id_user' => $user->id_user,
            'nama_pelanggan' => 'Sinta Dewi',
            'waktu_order' => $today->copy()->setTime(12, 30)->utc(),
            'metode_bayar' => Order::BAYAR_QRIS,
        ]);
        $order->total_bayar = 50_000;
        $order->save();
        $order->orderItems()->create([
            'id_menu' => $menu->id_menu,
            'qty' => 2,
            'harga_satuan' => 25_000,
        ]);

        $oldOrder = Order::create([
            'kode_order' => 'LSG-HISTORY-OLD',
            'id_user' => $user->id_user,
            'nama_pelanggan' => 'Transaksi Kemarin',
            'waktu_order' => $today->copy()->subDay()->setTime(12, 0)->utc(),
            'metode_bayar' => Order::BAYAR_CASH,
        ]);
        $oldOrder->total_bayar = 10_000;
        $oldOrder->save();

        $this->actingAs($user)
            ->get(route('riwayat.index', ['q' => 'Sinta Dewi', 'period' => 'today']))
            ->assertOk()
            ->assertSee('Riwayat Pesanan')
            ->assertSee('Sinta Dewi')
            ->assertSee('2x Es Kopi Aren')
            ->assertSee('Rp 50.000')
            ->assertSee('Selesaikan')
            ->assertSee('Hapus')
            ->assertSee('Detail Struk')
            ->assertSee('Cetak Struk')
            ->assertDontSee('Transaksi Kemarin');

        $this->get(route('riwayat.index', ['q' => '2026-12-01']))
            ->assertOk()
            ->assertSee('LSG-HISTORY-ABC')
            ->assertDontSee('LSG-HISTORY-OLD');

        $this->get(route('riwayat.index', ['q' => '12:30']))
            ->assertOk()
            ->assertSee('LSG-HISTORY-ABC')
            ->assertDontSee('LSG-HISTORY-OLD');

        $this->get(route('riwayat.index', ['q' => (string) $order->id_order]))
            ->assertOk()
            ->assertSee('LSG-HISTORY-ABC')
            ->assertDontSee('LSG-HISTORY-OLD');

        $this->get(route('riwayat.index', ['period' => 'week']))
            ->assertOk()
            ->assertSee('LSG-HISTORY-ABC')
            ->assertSee('LSG-HISTORY-OLD');
    }

    public function test_history_page_shows_an_empty_state_when_no_orders_match(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('riwayat.index'))
            ->assertOk()
            ->assertSee('Tidak ada transaksi yang cocok dengan pencarian.');
    }

    public function test_invalid_history_period_redirects_with_a_validation_error(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('riwayat.index', ['period' => 'year']))
            ->assertRedirect()
            ->assertSessionHasErrors('period');
    }

    public function test_order_can_be_marked_complete_from_history(): void
    {
        $cashier = User::factory()->create();
        $order = Order::create([
            'kode_order' => 'LSG-COMPLETE-001',
            'id_user' => $cashier->id_user,
            'nama_pelanggan' => 'Pelanggan',
            'metode_bayar' => Order::BAYAR_QRIS,
        ]);

        $this->actingAs($cashier)
            ->patch(route('riwayat.complete', $order))
            ->assertRedirect()
            ->assertSessionHas('success', 'Pesanan berhasil ditandai selesai.');

        $this->assertDatabaseHas('orders', [
            'id_order' => $order->id_order,
            'status_order' => Order::STATUS_SELESAI,
        ]);

        $this->get(route('riwayat.index'))
            ->assertOk()
            ->assertSee('Selesai')
            ->assertDontSee('Selesaikan');
    }

    public function test_admin_can_delete_order_history_and_its_items(): void
    {
        $admin = User::factory()->admin()->create();
        $menu = Menu::create([
            'nama_menu' => 'Es Kopi Aren',
            'kategori' => 'Kopi',
            'harga' => 25_000,
            'status_tersedia' => true,
        ]);
        $order = Order::create([
            'kode_order' => 'LSG-DELETE-001',
            'id_user' => $admin->id_user,
            'nama_pelanggan' => 'Pelanggan',
            'metode_bayar' => Order::BAYAR_QRIS,
        ]);
        $orderItem = $order->orderItems()->create([
            'id_menu' => $menu->id_menu,
            'qty' => 1,
            'harga_satuan' => 25_000,
        ]);

        $this->actingAs($admin)
            ->delete(route('riwayat.destroy', $order))
            ->assertRedirect()
            ->assertSessionHas('success', 'Riwayat pesanan berhasil dihapus.');

        $this->assertDatabaseMissing('orders', ['id_order' => $order->id_order]);
        $this->assertDatabaseMissing('order_items', ['id_detail' => $orderItem->id_detail]);
    }

    public function test_cashier_cannot_delete_order_history(): void
    {
        $cashier = User::factory()->create();
        $order = Order::create([
            'kode_order' => 'LSG-DELETE-002',
            'id_user' => $cashier->id_user,
            'nama_pelanggan' => 'Pelanggan',
            'metode_bayar' => Order::BAYAR_QRIS,
        ]);

        $this->actingAs($cashier)
            ->get(route('riwayat.index'))
            ->assertOk()
            ->assertDontSee('Hapus');

        $this->delete(route('riwayat.destroy', $order))
            ->assertForbidden();

        $this->assertDatabaseHas('orders', ['id_order' => $order->id_order]);
    }

    public function test_order_history_actions_redirect_guests_to_login(): void
    {
        $cashier = User::factory()->create();
        $order = Order::create([
            'kode_order' => 'LSG-GUEST-001',
            'id_user' => $cashier->id_user,
            'nama_pelanggan' => 'Pelanggan',
            'metode_bayar' => Order::BAYAR_QRIS,
        ]);

        $this->patch(route('riwayat.complete', $order))
            ->assertRedirect(route('login.admin'));

        $this->delete(route('riwayat.destroy', $order))
            ->assertRedirect(route('login.admin'));

        $this->assertDatabaseHas('orders', [
            'id_order' => $order->id_order,
            'status_order' => Order::STATUS_DIPROSES,
        ]);
    }
}
