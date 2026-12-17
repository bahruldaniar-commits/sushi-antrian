# Panduan Sushi Antrian 🍣

## 1. Rekap Proyek

**Sushi Antrian** adalah aplikasi web restoran Jepang untuk **antrian masuk** dan **pemesanan makanan**.

| Bagian | Isi |
|---|---|
| Teknologi | Laravel 10, PHP 8.1, MySQL 8.0, Blade, Tailwind CSS, Laravel Breeze (login) |
| Lokasi | `C:\laragon\www\sushi-antrian` |
| Database | `sushi_antrian` (6 tabel utama + tabel `users` untuk akun staf) |
| Akun staf | `staf@sushi.test` / `password` (dibuat oleh seeder, tidak ada halaman daftar) |

### Fitur

**Pelanggan (tanpa login)**
- Ambil nomor antrian. Kategori meja dipilih otomatis dari jumlah orang:
  A = 1–2 orang, B = 3–4 orang, C = 5 orang atau lebih.
- Halaman tiket berisi status antrian, jumlah rombongan di depan, dan tombol batal.
- Pesan makanan dari menu, lalu mendapat struk berisi status pesanan dan status pembayaran.

**Staf (login)**
- **Antrian**: Panggil, Selesai, Lewati, Panggil ulang, Edit, dan Hapus, serta tambah tamu walk-in.
- **Kategori meja**: CRUD.
- **Menu makanan**: CRUD, dengan foto, status Tersedia/Habis, dan pencarian.
- **Kategori makanan**: CRUD.
- **Pesanan**: mengubah status (Baru → Diproses → Siap → Selesai, atau Batal) dan membuat pesanan dari kasir.
- **Pembayaran**: Belum Bayar, Lunas, atau Dikembalikan, dengan metode Tunai, QRIS, atau Debit.
- **Riwayat transaksi**: filter tanggal dan metode, total pendapatan, total refund, dan rekap per metode.

### Struktur Database

```
categories (kategori meja) 1 ── N tickets (antrian) 1 ── N orders (pesanan)
menu_categories            1 ── N menu_items (menu)
orders                     1 ── N order_items N ── 1 menu_items
users (akun staf)
```

### Aturan Penting

- Nomor antrian berawalan huruf kategori (A-001, B-001, …) dan **mulai dari 001 lagi setiap hari**.
- Status hanya bisa berpindah sesuai urutan. Contohnya, antrian "Selesai" tidak bisa dipanggil lagi.
- Nama dan harga menu **disalin** ke pesanan, jadi mengedit atau menghapus menu tidak mengubah riwayat transaksi.
- Pesanan yang **sudah lunas tidak bisa dihapus**, supaya laporan tetap utuh.
- Kategori yang masih dipakai (punya antrian atau menu) **tidak bisa dihapus**.
- Link tiket dan struk memakai kode acak, jadi pelanggan lain tidak bisa membuka atau membatalkan tiket orang lain.

---

## 2. Menyalakan Aplikasi (setiap kali mau dipakai)

1. Buka **Laragon**, lalu klik **Start All**. Tunggu sampai MySQL berstatus *started*.
2. Buka folder proyek di **VS Code**, lalu buka terminal dengan ``Ctrl+` ``.
3. Jalankan:
   ```powershell
   php artisan serve
   ```
4. Buka **http://127.0.0.1:8000** di browser.

Untuk mematikan: tekan `Ctrl+C` di terminal, lalu klik **Stop** di Laragon.

---

## 3. Simulasi Pemakaian Real Time

Pakai **dua jendela browser** supaya terlihat seperti di restoran sungguhan:

| Jendela | Peran | Cara membuka |
|---|---|---|
| Jendela biasa | **Staf / kasir** | http://127.0.0.1:8000/login |
| Jendela InPrivate/Incognito (`Ctrl+Shift+N`) | **Pelanggan** | http://127.0.0.1:8000 |

Jendela incognito diperlukan karena login staf dan pelanggan harus terpisah.

> **Catatan:** halaman **tidak berganti sendiri**. Setelah staf melakukan sesuatu, pelanggan menekan
> **↻ Perbarui status**, dan staf menekan F5 untuk melihat pesanan atau antrian baru.

### Skenario: satu hari di restoran

**11.00 — Restoran buka (staf)**
1. Login sebagai staf.
2. Buka **Menu**. Tandai menu yang bahannya habis sebagai *Habis* (Edit → hapus centang "Tersedia"), supaya pelanggan tidak bisa memesannya.

**11.05 — Pelanggan datang (pelanggan)**
1. Di halaman depan, klik **Ambil Nomor Antrian**.
2. Isi nama `Budi`, jumlah orang `2`, lalu klik **Ambil Nomor**.
3. Muncul tiket **A-001** dengan status *Menunggu*. Simpan link halaman ini.

**11.06 — Tamu datang tanpa HP (staf)**
- Klik **Walk-in**, lalu isi nama `Sari` dan jumlah orang `4`. Tamu ini mendapat nomor **B-001**.

**11.10 — Sambil menunggu, pelanggan memesan (pelanggan)**
1. Di halaman tiket A-001, klik **Pesan Makanan Sekarang**.
2. Tekan **+** pada menu yang diinginkan. Total di bawah layar langsung terhitung.
3. Klik **Pesan Sekarang**. Muncul struk **ORD-…-001** dengan status *Baru* dan *Belum Bayar*.

**11.12 — Meja kosong, staf memanggil (staf)**
1. Buka **Antrian** (F5), lalu klik **Panggil** pada A-001.
2. Di sisi pelanggan, tekan **↻ Perbarui status**. Tiket berubah menjadi merah: *"Silakan menuju meja kasir sekarang."*

Kalau pelanggan tidak datang, klik **Lewati**. Kalau ia datang belakangan, klik **Panggil ulang**.

**11.15 — Pelanggan duduk (staf)**
- Klik **Selesai** pada A-001.
- Buka **Pesanan**. Pesanan Budi muncul. Klik **Detail** → **Edit data**, lalu isi nomor meja.

**11.16–11.30 — Dapur bekerja (staf)**
- Di daftar **Pesanan**, klik **→ Diproses**, lalu **→ Siap Disajikan**, lalu **→ Selesai**.
- Setiap kali status berubah, pelanggan bisa melihatnya di struk dengan menekan **↻ Perbarui status**.

**11.45 — Pelanggan membayar (staf)**
1. Buka **Pesanan**, lalu **Detail** pesanan Budi.
2. Di kotak **Pembayaran**, pilih *Lunas* dan metode *QRIS*, lalu klik **Simpan Pembayaran**.
3. Struk pelanggan sekarang berstatus **Lunas**.

**21.00 — Tutup buku (staf)**
- Buka **Transaksi** dan atur tanggal ke hari ini. Di sana terlihat total pendapatan, jumlah transaksi, dan rekap per metode (Tunai/QRIS/Debit).
- Buka **Antrian** dan **Pesanan** dengan filter tanggal untuk melihat riwayat hari tertentu.

### Skenario tambahan untuk demo

| Uji | Langkah | Hasil yang diharapkan |
|---|---|---|
| Pembatalan | Pelanggan klik **Batalkan antrian** di tiket | Status menjadi *Batal* dan tombol batal hilang |
| Refund | Pada pesanan lunas, pilih *Dikembalikan* | Pesanan masuk ke kolom "Dikembalikan" di Transaksi |
| Menu habis | Hapus centang "Tersedia" pada menu | Menu itu hilang dari halaman `/menu` pelanggan |
| Pindah kategori | Edit antrian A-xxx menjadi 4 orang | Antrian pindah ke kategori B dengan nomor baru |
| Hapus terlindungi | Coba hapus kategori yang masih dipakai | Muncul pesan bahwa kategori tidak bisa dihapus |
| Keamanan | Buka `/register` | Halaman 404, karena pendaftaran publik dimatikan |

---

## 4. Mencoba dari HP (jaringan WiFi yang sama)

1. Jalankan server agar bisa diakses dari perangkat lain:
   ```powershell
   php artisan serve --host=0.0.0.0 --port=8000
   ```
2. Cari IP laptop. IP ini tertulis di judul jendela Laragon, misalnya `192.168.1.116`.
3. Di HP, buka `http://192.168.1.116:8000`. HP berperan sebagai pelanggan, dan laptop sebagai staf.
4. Kalau tidak bisa dibuka, izinkan PHP di Windows Firewall (Private network).

---

## 5. Perintah yang Sering Dipakai

| Kebutuhan | Perintah |
|---|---|
| Menjalankan aplikasi | `php artisan serve` |
| Mengosongkan database dan mengisi data awal | `php artisan migrate:fresh --seed` |
| Mengisi ulang akun staf dan menu saja (tanpa menghapus) | `php artisan db:seed` |
| Mengubah tampilan (CSS langsung diperbarui) | `npm run dev` (di terminal kedua) |
| Build CSS final | `npm run build` |
| Foto menu tidak muncul | `php artisan storage:link` |
| Membersihkan cache | `php artisan optimize:clear` |

---

## 6. Masalah Umum

| Gejala | Solusi |
|---|---|
| Login: "Email atau kata sandi salah" | Akun belum ada. Jalankan `php artisan db:seed` |
| `SQLSTATE[HY000] [2002]` | MySQL belum jalan. Klik **Start All** di Laragon |
| Tampilan polos tanpa warna | Jalankan `npm run build` |
| Jam tidak sesuai | Zona waktu sudah WIB (`config/app.php`); jalankan `php artisan optimize:clear` |
| Error lain | Baca baris terakhir `storage/logs/laravel.log` |
