# Wuling Sales Catalog

Aplikasi web katalog kendaraan dan manajemen sales berbasis **Laravel 13**, **PostgreSQL**, **Filament v5**, dan **Tailwind CSS v4** dengan pendekatan *mobile-first* untuk pelanggan dan kontrol akses berbasis peran (RBAC) di panel admin.

---

## Fitur Utama

### Katalog Publik (`/` & `/mobil/{slug}`)
- Tampilan *mobile-first* tanpa perlu login.
- Filter kategori (*Semua*, *EV*, *Hybrid*, *SUV*, *MPV*) dan pencarian model mobil.
- Halaman detail mobil dengan galeri foto interaktif (filter berdasarkan warna), pemilih varian dinamis (otomatis memperbarui harga OTR & ringkasan powertrain), *accordion* spesifikasi teknis, kalkulator simulasi kredit ringan, serta tombol **Tanya Sales** ke WhatsApp.

### Panel Admin (`/admin`)
- Autentikasi berbasis tabel `master_user` & `master_role` dengan **Laravel Policy**.
- **Approval Gate:** Hanya akun berstatus `Active` yang dapat masuk ke `/admin` (`Pending` dan `Inactive` otomatis ditolak).
- **Initial Password Policy:** Akun dengan `flagInitialChangePassword = 'YES'` diarahkan untuk mengganti password saat login pertama kali.
- **RBAC:**
  - **Super Admin:** Mengelola `Master User` (CRUD & approval akun) dan seluruh katalog kendaraan.
  - **Sales:** Mengelola katalog kendaraan (`car_models`, varian, spesifikasi, warna, dan galeri foto), tanpa akses ke menu `Master User` (`403 Forbidden`).

---

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 13
- **Database:** PostgreSQL
- **Admin Panel:** Filament v5
- **Frontend Publik:** Blade, Tailwind CSS v4 (Vite), Vanilla JS
- **Testing & Formatter:** PHPUnit 12, Laravel Pint

---

## Cara Menjalankan di Lokal

1. **Install dependensi PHP & Node.js:**
   ```bash
   composer install
   npm install
   ```

2. **Siapkan file environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database PostgreSQL dan kontak WhatsApp sales di `.env`:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=wuling_sales
   DB_USERNAME=postgres
   DB_PASSWORD=

   FILESYSTEM_DISK=public
   PUBLIC_DISK_URL=/storage

   SALES_CONTACT_NAME="William Arios"
   SALES_WHATSAPP_NUMBER=6282129618748
   ```

3. **Migrasi database & jalankan seeder awal:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

4. **Build aset frontend & jalankan server:**
   ```bash
   npm run build
   php artisan serve
   ```
   Akses katalog publik di `http://localhost:8000` dan panel admin di `http://localhost:8000/admin`.

---

## Akun Demo (Seeder Lokal)

Password default semua akun demo adalah `password`:

| Role | Email | Status | Catatan |
| :--- | :--- | :--- | :--- |
| Super Admin | `admin@wuling.local` | `Active` | Akses penuh user & katalog |
| Sales | `sales@wuling.local` | `Active` | Akses katalog saja |
| Sales | `pending@wuling.local` | `Pending` | Uji penolakan login sebelum di-approve |
| Sales | `newuser@wuling.local` | `Active` | Uji wajib ganti password awal (`YES`) |

---

## Pengujian

Jalankan seluruh unit & feature test dengan perintah:

```bash
php artisan test
```
