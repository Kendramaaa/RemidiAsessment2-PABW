# AgriSense — Platform Monitoring Sensor Pertanian Kabupaten Bandung

Aplikasi web fullstack berbasis **Laravel 12** dengan arsitektur **HMVC (Hierarchical Model-View-Controller)** untuk mendukung pertanian presisi di Dinas Pertanian Kabupaten Bandung. Aplikasi ini memungkinkan **Admin** mengelola data sensor pertanian dan **Petani** melaporkan kondisi sensor beserta unggahan bukti foto/dokumen secara asinkron menggunakan **jQuery AJAX**.

## Fitur Utama

* **Arsitektur HMVC (`nwidart/laravel-modules`)**: Fitur dipisahkan menjadi modul independen `Modules/Sensor` dan `Modules/Laporan`.
* **Autentikasi & Role-Based Access Control (RBAC)**:
  * Registrasi mandiri otomatis mendapatkan role `petani`.
  * Middleware `role` (`RoleMiddleware`) membatasi akses route admin dan mengembalikan halaman **403 Forbidden** jika diakses oleh petani.
* **Modul Sensor (`Modules/Sensor`)**:
  * CRUD data sensor pertanian (`nama_sensor`, `jenis_sensor`, `lokasi_lahan`, `deskripsi`, `ambang_batas`).
  * Pencarian data dan paginasi 10 data per halaman (khusus Admin untuk tambah, edit, dan hapus; Petani hanya melihat daftar sensor).
* **Modul Laporan (`Modules/Laporan`)**:
  * CRUD laporan kondisi sensor tanpa memuat ulang halaman menggunakan **jQuery `$.ajax()`** dan **`FormData`**.
  * Unggah file bukti (`jpg`, `jpeg`, `png`, `pdf`, maks. 2 MB) ke `storage/app/public/bukti-laporan` dengan tautan **Lihat Bukti**.
  * Validasi berbasis Form Request dengan tampilan pesan error langsung di bawah input terkait.
* **UI & Pengalaman Pengguna**:
  * Dibangun dengan **Bootstrap 5.3**, **Bootstrap Icons**, dan **jQuery 3.7**.
  * Dilengkapi tombol **Mode Terang / Gelap** (`localStorage`) dan **Loading Overlay** saat proses pengiriman data.

## Teknologi yang Digunakan

* **Backend**: PHP 8.2+, Laravel 12, `nwidart/laravel-modules`, `wikimedia/composer-merge-plugin`
* **Frontend**: Laravel Blade, Bootstrap 5.3, Bootstrap Icons, jQuery 3.7 (AJAX & FormData)
* **Database**: MySQL / MariaDB (`agrisense`)

## Struktur Modul

```text
agrisense/
├── app/
│   ├── Http/
│   │   ├── Controllers/Auth/AuthController.php
│   │   ├── Controllers/DashboardController.php
│   │   ├── Controllers/ProfileController.php
│   │   └── Middleware/RoleMiddleware.php
│   └── Models/User.php
├── Modules/
│   ├── Sensor/
│   │   ├── app/Http/Controllers/SensorController.php
│   │   ├── app/Http/Requests/
│   │   ├── app/Models/Sensor.php
│   │   ├── database/migrations/
│   │   ├── database/seeders/SensorDatabaseSeeder.php
│   │   ├── resources/views/
│   │   └── routes/web.php
│   └── Laporan/
│       ├── app/Http/Controllers/LaporanController.php
│       ├── app/Http/Requests/
│       ├── app/Models/Laporan.php
│       ├── database/migrations/
│       ├── resources/views/
│       └── routes/web.php
└── resources/views/
    ├── layouts/main.blade.php
    ├── partials/navbar.blade.php
    ├── auth/
    ├── errors/403.blade.php
    └── dashboard.blade.php
```

## Cara Instalasi & Menjalankan di Lokal

1. **Clone repositori**
   ```bash
   git clone [https://github.com/Kendramaaa/](https://github.com/Kendramaaa/)[nama-repo-agrisense].git
   cd agrisense
   ```

2. **Install dependensi Composer**
   ```bash
   composer install
   composer dump-autoload
   ```

3. **Konfigurasi Environment**
   Salin file `.env.example` menjadi `.env`, buat database MySQL bernama `agrisense`, lalu sesuaikan konfigurasi database di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=agrisense
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate Key, Migrasi, Seeder, dan Storage Link**
   ```bash
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

5. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses `http://127.0.0.1:8000`.

## Akun Uji (Hasil Seeder)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@agrisense.id` | `password` |
| **Petani** | `petani@agrisense.id` | `password` |

## Pengembang

* **Nama**: Muhammad Bagas Ramadhan
* **NIM**: 707012500037
* **Kelas**: 49-03 — D4 Sistem Informasi Kota Cerdas, Universitas Telkom
* **GitHub**: [@Kendramaaa](https://github.com/Kendramaaa)
