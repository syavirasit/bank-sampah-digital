# Bank Sampah Digital

Aplikasi web (Laravel 13, PHP, MySQL, Blade) untuk mengelola bank sampah. Nasabah meminta jemput sampah, petugas menimbang dan mencatat setoran, saldo nasabah bertambah otomatis, lalu saldo dapat ditarik. Dibuat sebagai Tugas Akhir Mandiri Pemrograman Berbasis Web Lanjutan.

## Fitur
**Nasabah**
- Registrasi (otomatis login), login, dan logout
- Dashboard: saldo, total sampah yang disetor, jumlah setoran, jemput aktif
- Permintaan jemput sampah (alamat, tanggal, perkiraan berat) dan pembatalan selama masih menunggu
- Riwayat setoran beserta rincian jenis sampah, berat, harga, dan subtotal
- Pengajuan penarikan saldo (tunai atau dompet digital), minimal Rp 10.000

**Petugas**
- Dashboard: jumlah nasabah, antrean jemput dan penarikan, total sampah per kelompok
- Menjadwalkan atau membatalkan permintaan jemput
- Mencatat setoran dengan banyak jenis sampah sekaligus; saldo nasabah otomatis bertambah dan permintaan jemput ditandai selesai
- Menyetujui atau menolak penarikan (saldo otomatis berkurang)
- Mengelola kategori sampah dan harga per kg (CRUD), serta daftar nasabah

**Keamanan dan ketepatan data**
- Hak akses per peran; kolom `role` dan `saldo` tidak bisa diubah lewat form
- Setoran dan penarikan diproses dalam transaksi database dengan penguncian baris
- Harga saat setoran disimpan pada `detail_setoran`, sehingga perubahan harga tidak mengubah riwayat

## Struktur database (14 tabel)
| Tabel | Fungsi |
|---|---|
| `users` | Akun nasabah dan petugas, beserta saldo |
| `kategori_sampah` | Jenis sampah dan harga per kg |
| `setoran` | Satu kali penyerahan sampah (total berat dan nilai) |
| `detail_setoran` | Rincian jenis sampah dalam satu setoran |
| `permintaan_jemput` | Permintaan nasabah agar sampah dijemput |
| `penarikan_saldo` | Pengajuan penarikan saldo |
| `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens`, `migrations` | Tabel standar Laravel |

## Cara menjalankan
Siapkan database dengan salah satu cara berikut.

**Cara A, impor file SQL:** buat database kosong `bank_sampah_digital_v2` di phpMyAdmin, pilih database itu, buka tab **Import**, pilih file `database/bank_sampah_digital_v2.sql`, lalu klik **Import**. Perintah `php artisan migrate --seed` tidak perlu dijalankan.

**Cara B, lewat migrasi Laravel:** buat database kosong `bank_sampah_digital_v2`, lalu jalankan `php artisan migrate --seed` pada langkah di bawah.

Langkah umum (buka terminal di folder proyek):
```
composer install
copy .env.example .env        (Linux/Mac: cp .env.example .env)
php artisan key:generate
php artisan migrate --seed    (lewati bila memakai Cara A)
php artisan serve
```
Buka http://localhost:8000

Akun contoh (kata sandi semuanya `password123`):
- Petugas: `petugas@example.com`
- Nasabah: `nasabah@example.com`

Laravel 13 membutuhkan PHP 8.3 atau lebih baru. Cek dengan `php -v`. Harga sampah pada data contoh hanya untuk demo.

## Pengujian
`php artisan test` menjalankan 8 tes otomatis (registrasi, hak akses, perhitungan saldo setoran, jemput selesai, batas penarikan, penarikan tidak diproses dua kali, privasi setoran).
