# Sushi Antrian 🍣

Sistem antrian & pemesanan restoran Jepang (Laravel 10 + Blade + Tailwind + Breeze). Butuh **PHP 8.1+** dan MySQL.

## Fitur
- **Pelanggan (tanpa login):** ambil nomor antrian, lihat tiket & posisi antrian lewat link unik, batalkan antrian.
- **Staf (login):** dashboard antrian per kategori, filter tanggal/status, ringkasan harian,
  buat antrian walk-in, edit, hapus, aksi Panggil / Selesai / Lewati / Panggil ulang.
- **Pemesanan makanan:** pelanggan memilih menu di `/menu` (bisa dikaitkan ke tiket antrian), mendapat struk di `/pesananku/{token}`.
- **Staf – pesanan:** daftar per tanggal, filter status & pembayaran, ubah status (Baru → Diproses → Siap → Selesai / Batal), catat pembayaran (Tunai/QRIS/Debit, Lunas/Refund), buat pesanan kasir.
- **CRUD menu makanan** (dengan foto) dan **CRUD kategori makanan**.
- **Riwayat transaksi:** filter periode & metode, total pendapatan, refund, rekap per metode.
- **CRUD Kategori meja** (relasi 1 kategori → banyak antrian). Nomor berawalan kategori (A-001) dan reset tiap hari.

## Instalasi
```bash
composer install
npm install && npm run build
cp .env.example .env   # lalu atur DB_DATABASE=sushi_antrian
php artisan key:generate
php artisan migrate --seed
php artisan storage:link   # untuk foto menu
```

Akun staf bawaan: `staf@sushi.test` / `password`

## Struktur penting
- `app/Models/Ticket.php` — logika nomor antrian & transisi status
- `app/Models/Category.php` — kategori meja
- `app/Http/Controllers/PublicQueueController.php` — halaman pelanggan
- `app/Http/Controllers/Staff/*` — CRUD staf
- `resources/views/{public,staff}` — tampilan
