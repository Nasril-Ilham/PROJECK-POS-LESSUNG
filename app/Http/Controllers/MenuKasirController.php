<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\View\View;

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
}
