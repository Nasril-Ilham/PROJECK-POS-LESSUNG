# Algoritma dan Logika Aplikasi LessungCoffee

Dokumen ini mencatat algoritma dan aturan pemrosesan yang ditemukan pada kode aplikasi saat ini. Aplikasi menggunakan logika bisnis POS konvensional; tidak ditemukan algoritma machine learning, rekomendasi otomatis, atau peramalan.

## Daftar algoritma
  
### 1. Menu Retrieval and Sorting

- Halaman kasir hanya mengambil menu dengan `status_tersedia = true`.
- Hasil menu diurutkan berdasarkan nama menu secara alfabetis.
- Daftar kategori dibentuk dari kategori yang ada pada menu tersedia, menghapus duplikat, lalu mengurutkannya.
- Sumber: [MenuKasirController.php](app/Http/Controllers/MenuKasirController.php), [Menu.php](app/Models/Menu.php).

### 2. Menu Search and Filtering

- **Kasir:** nama menu dibandingkan dengan kata pencarian tanpa membedakan kapitalisasi (normalisasi lokal `id-ID`). Kategori yang dipilih harus sama persis, kecuali filter “Semua”.
- **Kelola menu:** pencarian tanpa membedakan kapitalisasi dilakukan pada gabungan nama dan deskripsi. Filter kategori menggunakan kecocokan kategori yang sama persis.
- Pencarian dan kategori digabung dengan logika **AND**: menu harus cocok dengan keduanya agar tetap terlihat.
- Sumber: [app.js](resources/js/app.js), [menu.blade.php](resources/views/menu-kasir/menu.blade.php), [kelola_menu.blade.php](resources/views/kelola%20menu/kelola_menu.blade.php).

### 3. Shopping Cart and Total Calculation

- Keranjang di sisi kasir menyimpan item berdasarkan ID menu. Menambahkan menu yang sudah ada menaikkan kuantitasnya; kuantitas yang dikurangi sampai di bawah satu menghapus item dari keranjang.
- Subtotal dihitung dengan rumus:

  `subtotal = Σ(harga_satuan × kuantitas)`

- Total bayar saat ini sama dengan subtotal; pajak dan diskon belum diterapkan.
- Sumber: [app.js](resources/js/app.js), [Order.php](app/Models/Order.php), [OrderItem.php](app/Models/OrderItem.php).

### 4. Payment Validation and Change Calculation

- Input uang tunai menerima bilangan bulat polos (contoh `50000`) atau format ribuan bertitik (contoh `50.000`). Format lain ditolak.
- Nominal yang diterima harus bilangan bulat aman dan tidak boleh kurang dari total.
- Untuk pembayaran tunai:

  `kembalian = uang_diterima - total_bayar`

- Untuk QRIS, uang bayar dicatat sebesar total dan kembalian adalah `0`.
- Validasi di browser membantu pengguna, sedangkan server tetap memvalidasi data pembayaran dan menolak pembayaran tunai yang kurang.
- Sumber: [app.js](resources/js/app.js), [Order.php](app/Models/Order.php), [MenuKasirController.php](app/Http/Controllers/MenuKasirController.php).

### 5. Atomic Transaction Processing

- Server memvalidasi metode pembayaran, status pesanan, daftar item, ID menu yang unik, dan kuantitas.
- Pembuatan pesanan, pengambilan menu yang masih tersedia, penyimpanan detail, perhitungan total, dan pembayaran dilakukan dalam satu transaksi basis data. Baris menu dikunci saat dipakai untuk mengurangi risiko perubahan menu bersamaan dengan transaksi.
- Jika satu langkah gagal, transaksi basis data dibatalkan sehingga tidak tersimpan sebagai transaksi setengah jadi.
- Harga satuan dan subtotal item disimpan sebagai snapshot ketika transaksi dibuat. Perubahan harga menu berikutnya tidak mengubah rincian transaksi lama.
- Sumber: [MenuKasirController.php](app/Http/Controllers/MenuKasirController.php), [Order.php](app/Models/Order.php), [OrderItem.php](app/Models/OrderItem.php).

### 6. Order Code Generation

- Kode pesanan dibentuk dari awalan `LSG-`, waktu saat ini dengan format `ymdHis`, dan empat karakter acak kapital.
- Contoh pola: `LSG-261130143005-A7K2`.
- Kode ini mengurangi kemungkinan bentrok; bagian acak bukan jaminan matematis bahwa kode selalu unik.
- Sumber: [Order.php](app/Models/Order.php).

### 7. Dashboard Data Aggregation

- Batas hari dan bulan dihitung menurut zona waktu bisnis `Asia/Jakarta`, lalu dikonversi ke UTC untuk pencarian waktu di basis data.
- Pendapatan dan jumlah transaksi hari ini dikelompokkan menurut metode pembayaran. Ringkasan bulanan menghitung jumlah dan total transaksi pada bulan berjalan.
- Dashboard juga mengambil maksimal empat pesanan terbaru pada hari ini.
- Sumber: [DashboardController.php](app/Http/Controllers/DashboardController.php).

### 8. Search, Filtering, and Pagination

- Riwayat dapat dicari berdasarkan nama pelanggan, kode pesanan, ID numerik, tanggal berformat `YYYY-MM-DD`, atau jam `HH:mm`.
- Tanggal dan jam hanya dipakai jika format serta nilainya valid. Tanggal dan batas filter waktu dikonversi dari `Asia/Jakarta` ke UTC sebelum dibandingkan dengan waktu transaksi.
- Filter periode tersedia untuk semua data, hari ini, dan minggu ini (dimulai Senin).
- Hasil diurutkan dari pesanan terbaru dan ditampilkan delapan pesanan per halaman; parameter pencarian tetap dibawa saat berpindah halaman.
- Sumber: [RiwayatController.php](app/Http/Controllers/RiwayatController.php).

### 9. Role-Based Access Control (RBAC)

- Login admin dan kasir menggunakan peran yang berbeda, dan masing-masing diarahkan ke halaman awal yang sesuai.
- Middleware autentikasi membatasi halaman untuk pengguna yang sudah masuk. Middleware kapabilitas membatasi dashboard, pengelolaan menu, dan penghapusan riwayat sesuai perannya.
- Sumber: [AuthController.php](app/Http/Controllers/Auth/AuthController.php), [web.php](routes/web.php).

## Batasan yang diketahui

- Total saat ini hanya subtotal item; tidak ada kalkulasi pajak, diskon, atau biaya layanan.
- Tidak ada perhitungan stok/inventori, rekomendasi menu, atau prediksi penjualan yang ditemukan pada alur yang ditinjau.
- Perhitungan di browser digunakan untuk tampilan dan umpan balik. Server menghitung ulang nilai transaksi sebelum menyimpan agar nilai yang tersimpan tidak bergantung pada hasil browser.
