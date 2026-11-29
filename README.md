# Besra Inventory

Sistem Informasi Persediaan Gudang berbasis Laravel untuk PT Besra Utama Sinaran. Proyek ini dibuat mengikuti ruang lingkup skripsi **“Rancang Bangun Sistem Informasi Persediaan Gudang Berbasis Web.”**

## Cara tercepat untuk Windows + AMPPS

1. Ekstrak aplikasi ke `C:\BesraInventory` (hindari Desktop/OneDrive).
2. Aktifkan Apache dan MySQL pada AMPPS.
3. Klik dua kali `SETUP_OTOMATIS.bat`.
4. Masukkan password root MySQL AMPPS satu kali ketika diminta.
5. Setelah setup selesai, aplikasi terbuka otomatis.

Untuk pemakaian berikutnya cukup klik `JALANKAN_APLIKASI.bat`. Petunjuk sangat ringkas juga tersedia pada `MULAI_DI_SINI.txt`.

## Fitur

- autentikasi dan pembatasan akun aktif;
- tiga peran: administrator, petugas gudang, dan pimpinan;
- data pengguna, kategori, satuan, barang, dan pemasok;
- barang masuk yang otomatis menambah stok;
- barang keluar dengan validasi stok tersedia;
- stok minimum pada dashboard dan laporan;
- stock opname serta penyesuaian stok;
- riwayat pergerakan per barang dan nomor referensi;
- laporan stok, barang masuk, dan barang keluar;
- cetak/simpan PDF melalui halaman cetak peramban;
- ekspor laporan stok ke CSV yang dapat dibuka di Excel;
- nomor dokumen otomatis `BM/BK/SO-YYYYMM-NNNN`;
- data demonstrasi dan tiga akun contoh.

## Persyaratan

- PHP 8.2 atau lebih baru;
- Composer 2;
- MySQL 8/MariaDB;
- ekstensi PHP umum Laravel: OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath, dan Fileinfo.

Laragon direkomendasikan untuk Windows karena PHP, Composer, dan MySQL lebih mudah disiapkan. Proyek tidak memerlukan Node.js karena CSS dan JavaScript sudah tersedia di folder `public`.

## Instalasi pada Laragon/XAMPP

1. Ekstrak folder proyek ke:

   - Laragon: `C:\laragon\www\besra-inventory`
   - XAMPP: `C:\xampp\htdocs\besra-inventory`

2. Buka Terminal/CMD pada folder proyek, lalu jalankan:

   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   ```

3. Buat database MySQL:

   ```sql
   CREATE DATABASE besra_inventory
   CHARACTER SET utf8mb4
   COLLATE utf8mb4_unicode_ci;
   ```

4. Sesuaikan `.env`:

   ```env
   DB_DATABASE=besra_inventory
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Buat tabel dan data demonstrasi:

   ```bash
   php artisan migrate --seed
   ```

6. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

7. Buka `http://127.0.0.1:8000`.

## Akun contoh

| Peran | Email | Kata sandi |
|---|---|---|
| Administrator | `admin@besra.test` | `Password123!` |
| Petugas gudang | `petugas@besra.test` | `Password123!` |
| Pimpinan | `pimpinan@besra.test` | `Password123!` |

Ganti seluruh kata sandi contoh sebelum penggunaan produksi.

## Menjalankan pengujian

```bash
php artisan test
```

Pengujian unit memeriksa aturan stok tanpa web server dan database fisik. Pengujian fitur memeriksa autentikasi dengan database SQLite sementara. Instrumen 30 skenario manual tersedia pada `PENGUJIAN_BLACK_BOX.md`.

## Struktur penting

```text
app/
├── Application/       kontrak, DTO, dan service/use case
├── Domain/            exception dan aturan domain
├── Http/              controller dan middleware
├── Infrastructure/    implementasi repository dan transaksi database
└── Models/            model Eloquent internal
database/
├── migrations/        struktur MySQL
└── seeders/           akun dan data contoh
resources/views/       antarmuka Blade
public/css, public/js  aset siap pakai
```

Penjelasan batas lapisan tersedia pada `ARCHITECTURE.md`.

## Penggunaan produksi

- set `APP_ENV=production` dan `APP_DEBUG=false`;
- arahkan document root hosting ke folder `public`;
- gunakan HTTPS;
- ganti seluruh akun/kata sandi contoh;
- jalankan `php artisan config:cache`;
- jadwalkan pencadangan database;
- jangan mengubah `current_stock` langsung di database;
- koreksi stok hanya melalui stock opname agar jejak audit tetap tersedia.

## Hubungan dengan skripsi

Setelah aplikasi dijalankan, lakukan 30 pengujian pada `PENGUJIAN_BLACK_BOX.md`, simpan tangkapan layar bukti, lalu masukkan hasil aktual ke BAB IV. Kesimpulan tingkat keberhasilan pada BAB V harus dihitung dari hasil uji sebenarnya.
