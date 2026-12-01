<?php

namespace Tests\Feature;

use App\Models\Menu;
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
}
