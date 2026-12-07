<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KelolaMenuRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_menu_management_page_lists_menu_status_and_includes_shared_sidebar(): void
    {
        Menu::create([
            'nama_menu' => 'Kopi Susu',
            'kategori' => 'Kopi',
            'deskripsi' => 'Kopi dengan susu.',
            'harga' => 18_000,
            'status_tersedia' => true,
        ]);
        Menu::create([
            'nama_menu' => 'Matcha',
            'kategori' => 'Milk Based',
            'harga' => 24_000,
            'status_tersedia' => false,
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('menu.manage'))
            ->assertOk()
            ->assertSee('Kelola Data Menu')
            ->assertSee('Kopi Susu')
            ->assertSee('Rp 18.000')
            ->assertSee('Tambah Menu Baru')
            ->assertSee('Deskripsi Singkat')
            ->assertSee('Simpan Menu')
            ->assertSee('Tersedia')
            ->assertSee('Habis')
            ->assertSee('aria-current="page"', false);
    }

    public function test_admin_can_create_menu(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('menu.store'), [
                'nama_menu' => 'Kopi Gula Aren',
                'kategori' => 'Kopi',
                'deskripsi' => 'Kopi susu gula aren.',
                'harga' => 22_000,
                'status_tersedia' => '1',
            ])
            ->assertRedirect(route('menu.manage'))
            ->assertSessionHas('success', 'Menu berhasil ditambahkan.');

        $this->assertDatabaseHas('menus', [
            'nama_menu' => 'Kopi Gula Aren',
            'kategori' => 'Kopi',
            'deskripsi' => 'Kopi susu gula aren.',
            'harga' => 22_000,
            'status_tersedia' => true,
        ]);
    }

    public function test_admin_can_update_menu_details_and_availability(): void
    {
        $admin = User::factory()->admin()->create();
        $menu = Menu::create([
            'nama_menu' => 'Kopi Lama',
            'kategori' => 'Kopi',
            'harga' => 18_000,
            'foto' => 'menus/kopi-lama.jpg',
            'status_tersedia' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('menu.update', $menu), [
                'nama_menu' => 'Kopi Baru',
                'kategori' => 'Milk Based',
                'deskripsi' => 'Resep baru.',
                'harga' => 25_000,
                'status_tersedia' => '0',
            ])
            ->assertRedirect(route('menu.manage'))
            ->assertSessionHas('success', 'Menu berhasil diperbarui.');

        $this->assertDatabaseHas('menus', [
            'id_menu' => $menu->id_menu,
            'nama_menu' => 'Kopi Baru',
            'kategori' => 'Milk Based',
            'deskripsi' => 'Resep baru.',
            'harga' => 25_000,
            'foto' => 'menus/kopi-lama.jpg',
            'status_tersedia' => false,
        ]);
    }

    public function test_admin_can_delete_menu_without_order_history(): void
    {
        $admin = User::factory()->admin()->create();
        $menu = Menu::create([
            'nama_menu' => 'Menu Dihapus',
            'kategori' => 'Kopi',
            'harga' => 18_000,
            'status_tersedia' => true,
        ]);

        $this->actingAs($admin)
            ->delete(route('menu.destroy', $menu))
            ->assertRedirect(route('menu.manage'))
            ->assertSessionHas('success', 'Menu berhasil dihapus.');

        $this->assertDatabaseMissing('menus', ['id_menu' => $menu->id_menu]);
    }

    public function test_menu_used_in_order_history_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $menu = Menu::create([
            'nama_menu' => 'Menu Terjual',
            'kategori' => 'Kopi',
            'harga' => 18_000,
            'status_tersedia' => true,
        ]);
        $order = Order::create([
            'kode_order' => 'LSG-MENU-ORDER-001',
            'id_user' => $admin->id_user,
            'nama_pelanggan' => 'Pelanggan',
            'metode_bayar' => Order::BAYAR_QRIS,
        ]);
        $order->orderItems()->create([
            'id_menu' => $menu->id_menu,
            'qty' => 1,
            'harga_satuan' => 18_000,
        ]);

        $this->actingAs($admin)
            ->delete(route('menu.destroy', $menu))
            ->assertRedirect()
            ->assertSessionHasErrors([
                'menu' => 'Menu yang sudah digunakan dalam transaksi tidak dapat dihapus. Ubah statusnya menjadi Habis.',
            ]);

        $this->assertDatabaseHas('menus', ['id_menu' => $menu->id_menu]);
    }

    public function test_cashier_cannot_create_update_or_delete_menu(): void
    {
        $cashier = User::factory()->create();
        $menu = Menu::create([
            'nama_menu' => 'Menu Aman',
            'kategori' => 'Kopi',
            'harga' => 18_000,
            'status_tersedia' => true,
        ]);
        $attributes = [
            'nama_menu' => 'Menu Diubah',
            'kategori' => 'Kopi',
            'harga' => 20_000,
            'status_tersedia' => '1',
        ];

        $this->actingAs($cashier)
            ->post(route('menu.store'), $attributes)
            ->assertForbidden();

        $this->put(route('menu.update', $menu), $attributes)
            ->assertForbidden();

        $this->delete(route('menu.destroy', $menu))
            ->assertForbidden();

        $this->assertDatabaseCount('menus', 1);
        $this->assertDatabaseHas('menus', [
            'id_menu' => $menu->id_menu,
            'nama_menu' => 'Menu Aman',
        ]);
    }

    public function test_invalid_menu_data_is_rejected_without_creating_a_menu(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('menu.store'), [
                'nama_menu' => 'Harga Tidak Valid',
                'kategori' => 'Kopi',
                'harga' => -1,
                'status_tersedia' => '1',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('harga');

        $this->assertDatabaseCount('menus', 0);
    }

    public function test_menu_write_actions_redirect_guests_to_login(): void
    {
        $menu = Menu::create([
            'nama_menu' => 'Menu Aman',
            'kategori' => 'Kopi',
            'harga' => 18_000,
            'status_tersedia' => true,
        ]);
        $attributes = [
            'nama_menu' => 'Menu Diubah',
            'kategori' => 'Kopi',
            'harga' => 20_000,
            'status_tersedia' => '1',
        ];

        $this->post(route('menu.store'), $attributes)
            ->assertRedirect(route('login.admin'));

        $this->put(route('menu.update', $menu), $attributes)
            ->assertRedirect(route('login.admin'));

        $this->delete(route('menu.destroy', $menu))
            ->assertRedirect(route('login.admin'));

        $this->assertDatabaseCount('menus', 1);
        $this->assertDatabaseHas('menus', [
            'id_menu' => $menu->id_menu,
            'nama_menu' => 'Menu Aman',
        ]);
    }
}
