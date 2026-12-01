<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\View\View;

class KelolaMenuController extends Controller
{
    public function __invoke(): View
    {
        $menus = Menu::query()
            ->orderBy('nama_menu')
            ->get(['id_menu', 'nama_menu', 'kategori', 'deskripsi', 'harga', 'status_tersedia']);
        $categories = $menus->pluck('kategori')->unique()->sort()->values();
        $categoryOptions = collect([
            'Kopi',
            'Milk Based',
            'Teh & Fruit Based',
            'Lokal & Familiar',
            'Makanan Berat',
            'Makanan Ringan',
        ])->merge($categories)->unique()->sort()->values();

        return view('kelola menu.kelola_menu', [
            'menus' => $menus,
            'categories' => $categories,
            'categoryOptions' => $categoryOptions,
        ]);
    }
}
