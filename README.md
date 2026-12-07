# LessungCoffee POS

LessungCoffee POS adalah aplikasi web untuk membantu operasional kasir kedai kopi, mulai dari pengelolaan menu hingga pencatatan transaksi dan pemantauan riwayat penjualan.

## Fitur

- Login dengan peran **Admin** dan **Kasir**.
- Kasir dapat melihat menu yang tersedia, mencari dan memfilter menu, mengelola keranjang, serta mencatat pembayaran tunai atau QRIS.
- Admin dapat mengelola menu dan melihat ringkasan penjualan pada dashboard.
- Riwayat transaksi dapat dicari dan difilter; status pesanan dapat diperbarui.
- Akses dashboard, pengelolaan menu, dan penghapusan riwayat dibatasi sesuai peran.

## Teknologi

- PHP 8.3 atau lebih baru
- Laravel 13
- SQLite sebagai database bawaan
- JavaScript, Vite, dan Tailwind CSS untuk antarmuka

## Menjalankan Secara Lokal

Pastikan PHP, Composer, Node.js, dan npm sudah terpasang. Dari PowerShell di direktori proyek, jalankan:

```powershell
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
if (!(Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite | Out-Null }
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
```

Seeder menyiapkan akun lokal dan data contoh untuk pengembangan. Ganti kredensial bawaan sebelum aplikasi digunakan di lingkungan produksi.

Jalankan aplikasi:

```powershell
php artisan serve
```

Buka `http://127.0.0.1:8000`. Untuk pengembangan aset frontend secara langsung, jalankan `npm run dev` di terminal terpisah.

## Pengujian

```powershell
php artisan test
```
