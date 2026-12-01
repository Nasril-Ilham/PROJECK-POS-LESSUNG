<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuKasirControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_qris_order_saves_server_calculated_totals_and_order_items(): void
    {
        $cashier = User::factory()->create();
        $menu = Menu::create([
            'nama_menu' => 'Es Kopi Aren',
            'kategori' => 'Kopi',
            'harga' => 25_000,
            'status_tersedia' => true,
        ]);

        $response = $this->actingAs($cashier)->postJson(route('orders.store'), [
            'customer_name' => 'Sinta Dewi',
            'payment_method' => Order::BAYAR_QRIS,
            'order_status' => Order::STATUS_DIPROSES,
            'subtotal' => 1,
            'total_bayar' => 1,
            'items' => [
                ['id_menu' => $menu->id_menu, 'quantity' => 2],
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('message', 'Pesanan berhasil disimpan.')
            ->assertJsonPath('order.nama_pelanggan', 'Sinta Dewi')
            ->assertJsonPath('order.subtotal', 50_000)
            ->assertJsonPath('order.total_bayar', 50_000)
            ->assertJsonPath('order.uang_bayar', 50_000)
            ->assertJsonPath('order.kembalian', 0)
            ->assertJsonPath('order.metode_bayar', Order::BAYAR_QRIS)
            ->assertJsonPath('order.status_order', Order::STATUS_DIPROSES)
            ->assertJsonPath('order.items.0.nama_menu', 'Es Kopi Aren')
            ->assertJsonPath('order.items.0.qty', 2)
            ->assertJsonPath('order.items.0.harga_satuan', 25_000)
            ->assertJsonPath('order.items.0.subtotal_item', 50_000);

        $this->assertDatabaseHas('orders', [
            'id_user' => $cashier->id_user,
            'nama_pelanggan' => 'Sinta Dewi',
            'metode_bayar' => Order::BAYAR_QRIS,
            'subtotal' => 50_000,
            'total_bayar' => 50_000,
            'uang_bayar' => 50_000,
            'kembalian' => 0,
            'status_order' => Order::STATUS_DIPROSES,
        ]);
        $this->assertDatabaseHas('order_items', [
            'id_menu' => $menu->id_menu,
            'qty' => 2,
            'harga_satuan' => 25_000,
            'subtotal_item' => 50_000,
        ]);
    }

    public function test_cash_order_saves_received_amount_change_and_selected_status(): void
    {
        $cashier = User::factory()->create();
        $menu = Menu::create([
            'nama_menu' => 'Roti Bakar',
            'kategori' => 'Snack',
            'harga' => 18_000,
            'status_tersedia' => true,
        ]);

        $response = $this->actingAs($cashier)->postJson(route('orders.store'), [
            'customer_name' => 'Budi',
            'payment_method' => Order::BAYAR_CASH,
            'order_status' => Order::STATUS_SELESAI,
            'cash_received' => 25_000,
            'items' => [
                ['id_menu' => $menu->id_menu, 'quantity' => 1],
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('order.total_bayar', 18_000)
            ->assertJsonPath('order.uang_bayar', 25_000)
            ->assertJsonPath('order.kembalian', 7_000)
            ->assertJsonPath('order.status_order', Order::STATUS_SELESAI);

        $this->assertDatabaseHas('orders', [
            'id_user' => $cashier->id_user,
            'metode_bayar' => Order::BAYAR_CASH,
            'total_bayar' => 18_000,
            'uang_bayar' => 25_000,
            'kembalian' => 7_000,
            'status_order' => Order::STATUS_SELESAI,
        ]);
    }

    public function test_cash_order_with_insufficient_payment_returns_422_without_saving(): void
    {
        $menu = Menu::create([
            'nama_menu' => 'Teh',
            'kategori' => 'Minuman',
            'harga' => 10_000,
            'status_tersedia' => true,
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->postJson(route('orders.store'), [
                'payment_method' => Order::BAYAR_CASH,
                'order_status' => Order::STATUS_DIPROSES,
                'cash_received' => 9_000,
                'items' => [
                    ['id_menu' => $menu->id_menu, 'quantity' => 1],
                ],
            ]);

        $response->assertUnprocessable()
            ->assertInvalid([
                'cash_received' => 'Uang yang diterima kurang dari total pembayaran.',
            ]);
        $this->assertDatabaseEmpty('orders');
        $this->assertDatabaseEmpty('order_items');
    }

    public function test_cash_order_without_received_amount_returns_422(): void
    {
        $menu = Menu::create([
            'nama_menu' => 'Kopi Hitam',
            'kategori' => 'Kopi',
            'harga' => 12_000,
            'status_tersedia' => true,
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->postJson(route('orders.store'), [
                'payment_method' => Order::BAYAR_CASH,
                'order_status' => Order::STATUS_DIPROSES,
                'items' => [
                    ['id_menu' => $menu->id_menu, 'quantity' => 1],
                ],
            ]);

        $response->assertUnprocessable()
            ->assertInvalid([
                'cash_received' => 'Masukkan jumlah uang yang diterima.',
            ]);
        $this->assertDatabaseEmpty('orders');
    }

    public function test_invalid_payment_method_and_order_status_return_422(): void
    {
        $menu = Menu::create([
            'nama_menu' => 'Kopi Susu',
            'kategori' => 'Kopi',
            'harga' => 15_000,
            'status_tersedia' => true,
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->postJson(route('orders.store'), [
                'payment_method' => 'Transfer',
                'order_status' => 'Menunggu',
                'items' => [
                    ['id_menu' => $menu->id_menu, 'quantity' => 1],
                ],
            ]);

        $response->assertUnprocessable()
            ->assertInvalid([
                'payment_method' => 'Metode pembayaran tidak valid.',
                'order_status' => 'Status pesanan tidak valid.',
            ]);
        $this->assertDatabaseEmpty('orders');
    }

    public function test_unavailable_menu_is_rejected_without_saving_order(): void
    {
        $menu = Menu::create([
            'nama_menu' => 'Menu Habis',
            'kategori' => 'Kopi',
            'harga' => 15_000,
            'status_tersedia' => false,
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->postJson(route('orders.store'), [
                'payment_method' => Order::BAYAR_QRIS,
                'order_status' => Order::STATUS_DIPROSES,
                'items' => [
                    ['id_menu' => $menu->id_menu, 'quantity' => 1],
                ],
            ]);

        $response->assertUnprocessable()
            ->assertInvalid([
                'items.0.id_menu' => 'Menu tidak tersedia atau sudah tidak aktif.',
            ]);
        $this->assertDatabaseEmpty('orders');
        $this->assertDatabaseEmpty('order_items');
    }

    public function test_empty_cart_is_rejected_without_saving_order(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->postJson(route('orders.store'), [
                'payment_method' => Order::BAYAR_QRIS,
                'order_status' => Order::STATUS_DIPROSES,
                'items' => [],
            ]);

        $response->assertUnprocessable()
            ->assertInvalid([
                'items' => 'Tambahkan minimal satu menu ke pesanan.',
            ]);
        $this->assertDatabaseEmpty('orders');
    }

    public function test_guest_cannot_save_an_order(): void
    {
        $this->postJson(route('orders.store'), [
            'payment_method' => Order::BAYAR_QRIS,
            'order_status' => Order::STATUS_DIPROSES,
            'items' => [],
        ])->assertUnauthorized();

        $this->assertDatabaseEmpty('orders');
    }
}
