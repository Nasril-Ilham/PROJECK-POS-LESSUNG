<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuKasirRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_menu_page_lists_available_products_and_includes_the_shared_sidebar(): void
    {
        Menu::create([
            'nama_menu' => 'Es Kopi Aren',
            'kategori' => 'Kopi',
            'deskripsi' => 'Kopi susu gula aren.',
            'harga' => 22_000,
            'status_tersedia' => true,
        ]);
        Menu::create([
            'nama_menu' => 'Menu Tidak Tersedia',
            'kategori' => 'Kopi',
            'harga' => 18_000,
            'status_tersedia' => false,
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('menu.index'))
            ->assertOk()
            ->assertSee('Menu & Kasir')
            ->assertSee('Es Kopi Aren')
            ->assertSee('Rp 22.000')
            ->assertSee(route('orders.store'), false)
            ->assertSee('type="text" data-cash-received', false)
            ->assertSee('data-receipt-dialog', false)
            ->assertSee('data-print-receipt', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee(route('menu.index'), false)
            ->assertDontSee(route('dashboard'), false)
            ->assertDontSee(route('menu.manage'), false)
            ->assertDontSee('Menu Tidak Tersedia');
    }
}
