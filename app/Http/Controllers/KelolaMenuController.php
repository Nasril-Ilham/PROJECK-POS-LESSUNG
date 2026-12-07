<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KelolaMenuController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $attributes = $this->validatedMenuAttributes($request);
        if (! $this->storeMenuPhoto($request, $attributes)) {
            return back()->withInput()->withErrors([
                'foto' => 'Foto menu gagal disimpan. Silakan coba lagi.',
            ]);
        }

        Menu::create($attributes);

        return to_route('menu.manage')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $attributes = $this->validatedMenuAttributes($request);
        if (! $this->storeMenuPhoto($request, $attributes)) {
            return back()->withInput()->withErrors([
                'foto' => 'Foto menu gagal disimpan. Silakan coba lagi.',
            ]);
        }

        if (! $menu->update($attributes)) {
            return back()->withInput()->withErrors([
                'menu' => 'Menu gagal diperbarui.',
            ]);
        }

        return to_route('menu.manage')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        return DB::transaction(function () use ($menu): RedirectResponse {
            $lockedMenu = Menu::query()->lockForUpdate()->findOrFail($menu->getKey());

            if ($lockedMenu->orderItems()->exists()) {
                return back()->withErrors([
                    'menu' => 'Menu yang sudah digunakan dalam transaksi tidak dapat dihapus. Ubah statusnya menjadi Habis.',
                ]);
            }

            if (! $lockedMenu->delete()) {
                return back()->withErrors([
                    'menu' => 'Menu gagal dihapus.',
                ]);
            }

            return to_route('menu.manage')->with('success', 'Menu berhasil dihapus.');
        });
    }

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

    /**
     * @return array<string, mixed>
     */
    private function validatedMenuAttributes(Request $request): array
    {
        return $request->validate([
            'nama_menu' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'harga' => ['required', 'integer', 'min:0'],
            'status_tersedia' => ['required', 'boolean'],
            'foto' => ['nullable', 'image', 'max:5120'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function storeMenuPhoto(Request $request, array &$attributes): bool
    {
        if (! $request->hasFile('foto')) {
            unset($attributes['foto']);

            return true;
        }

        $photoPath = $request->file('foto')->store('menus', 'public');
        if ($photoPath === false) {
            return false;
        }

        $attributes['foto'] = $photoPath;

        return true;
    }
}
