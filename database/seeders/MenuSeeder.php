<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Harga = harga tertinggi (varian panas/dingin) dalam Rupiah.
     */
    public function run(): void
    {
        $daftarMenu = [
            'Kopi' => [
                'Americano' => 12000,
                'V60' => 15000,
                'Kopi Creamy' => 15000,
                'Latte' => 15000,
                'Kopi Susu' => 15000,
                'Kopi Hazelnut' => 20000,
                'Kopi Vanilla' => 20000,
                'Kopi Karamel' => 20000,
                'Kopi Brown Sugar' => 20000,
            ],
            'Milk Based' => [
                'Cokelat Malt' => 12000,
                'Taro' => 12000,
                'Matcha' => 12000,
                'Red Velvet' => 12000,
                'Stroberi Latte' => 12000,
                'Thai Tea' => 12000,
                'Teh Tarik' => 12000,
                'Milo' => 12000,
            ],
            'Teh & Fruit Based' => [
                'Teh Jasmine' => 8000,
                'Teh Lemon' => 10000,
                'Teh Leci' => 10000,
                'Teh Peach' => 10000,
                'Mangonade' => 10000,
                'Lemonade' => 10000,
                'Orange Squash' => 10000,
                'Melon Squash' => 10000,
            ],
            'Lokal & Familiar' => [
                'Kopi Tubruk' => 7000,
                'Jahe Panas' => 10000,
                'Susu' => 12000,
                'Soda Gembira' => 12000,
                'Jeruk' => 10000,
                'Jus Mangga' => 12000,
                'Jus Naga' => 12000,
                'Jus Alpukat' => 12000,
                'Jus Jambu' => 12000,
            ],
            'Makanan Berat' => [
                'Nasi Sambal Ayam Lengkuas' => 15000,
                'Nasi Sambal Ayam Serundeng' => 15000,
                'Nasi Sambal Lele' => 15000,
                'Nasi Tahu Tempe Terong Telur' => 15000,
                'Nasi Tahu Tempe Terong' => 10000,
                'Nasi Sambal Bawang' => 15000,
                'Mie Nyemek' => 12000,
            ],
        ];

        foreach ($daftarMenu as $kategori => $menus) {
            foreach ($menus as $namaMenu => $harga) {
                Menu::updateOrCreate(
                    ['nama_menu' => $namaMenu],
                    ['kategori' => $kategori, 'harga' => $harga, 'status_tersedia' => true],
                );
            }
        }
    }
}
