# Belajar Laravel: Sistem Informasi Direktori & Inventaris Laboratorium Komputer

Proyek Laravel untuk mata kuliah Pemrograman Web Lanjut. Aplikasi utamanya adalah **Sistem Informasi Direktori & Inventaris Laboratorium Komputer**, yaitu pendataan kapasitas ruang lab dan status kesiapan perangkat praktikum. Repositori ini juga memuat latihan modul lainnya (MVC, autentikasi multi-role, RESTful API, error handling, dan laporan).

## Pembuat

| | |
|---|---|
| Nama | Rizki Sultan Afian |
| NIM | 231011402401 |
| Program Studi | Teknik Informatika |

## Fitur

- **Direktori Lab (MVC):** daftar lab, detail lab, filter status (Tersedia / Maintenance)
- **Perhitungan rasio mahasiswa per PC** dengan penanganan error (`try-catch`, `Log::error`) dan halaman 404 kustom
- **Laporan inventaris lab:** filter status, Export PDF (DomPDF), Export Excel (CSV UTF-8 BOM), dan Cetak Langsung
- **Autentikasi & otorisasi role** (pustakawan / anggota) pada portal E-Perpustakaan
- **RESTful API** katalog buku (`/api/buku`) beserta halaman klien berbasis Fetch API
- **Automated testing** dengan `php artisan test`

## Cara Menjalankan

Prasyarat: PHP dan Composer sesuai kebutuhan versi Laravel proyek, serta MySQL (XAMPP).

```bash
# 1. Unduh proyek
git clone https://github.com/Rizkisultanafian/belajar-laravel.git
cd belajar-laravel

# 2. Pasang dependensi
composer install

# 3. Siapkan konfigurasi
copy .env.example .env
php artisan key:generate
```

4. Buat database kosong bernama `belajar_laravel` di phpMyAdmin, lalu atur `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=belajar_laravel
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# 5. Buat tabel dan jalankan server
php artisan migrate
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Halaman Penting

| URL | Keterangan |
|---|---|
| `/laboratorium` | Direktori laboratorium |
| `/laboratorium/laporan` | Laporan inventaris (filter, PDF, CSV, cetak) |
| `/laboratorium/rasio/LAB-01/30` | Rasio mahasiswa per PC |
| `/perpus/login` | Portal E-Perpustakaan |
| `/api/buku` | Endpoint RESTful API katalog buku |

## Pengujian

```bash
php artisan test
```

## Catatan Keamanan

File `.env` dan folder `vendor/` **tidak** disertakan di repositori (diabaikan melalui `.gitignore`).
