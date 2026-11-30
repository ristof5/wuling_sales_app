# Starter Kit & Panduan Konteks Chat Baru
## Proyek: Aplikasi Sales & Katalog Mobil Wuling (Laravel + PostgreSQL + Filament + Tailwind)

Dokumen ini berisi panduan setup awal Laravel dan **prompt konteks siap pakai** untuk dipakai di chat baru setelah Anda berada di dalam folder project Laravel yang sudah diinisialisasi.

---

## 1. Langkah Setup Awal Project (Di Terminal Lokal)

Jalankan langkah berikut di direktori kerja Anda:

### A. Buat Project Laravel Baru
```bash
composer create-project laravel/laravel wuling-sales-app
cd wuling-sales-app
```

### B. Salin Dokumen Panduan ke Root Project
Pindahkan/salin file berikut ke root folder `wuling-sales-app/`:
* `PRD.md`
* `DESIGN.md`
* `STARTER_KIT.md` (opsional, untuk referensi checklist)

### C. Konfigurasi Database PostgreSQL (`.env`)
Pastikan PostgreSQL lokal sudah berjalan, buat database (misal `wuling_sales`), lalu sesuaikan `.env`:
```env
APP_NAME="Wuling Sales Catalog"
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=wuling_sales
DB_USERNAME=postgres
DB_PASSWORD=password_anda

FILESYSTEM_DISK=public
```

### D. Install Filament & Build Frontend (Tailwind)
Cek kompatibilitas versi Laravel yang terpasang lalu install Filament:
```bash
composer require filament/filament:"^3.2" -W
php artisan filament:install --panels
```
*(Catatan: Jika memakai Laravel 12 dan Filament v4 sudah rilis stabil saat setup, sesuaikan constraint composer dengan versi Filament terbaru yang kompatibel).*

Pastikan Node dependencies terpasang dan `storage:link` dibuat:
```bash
npm install
php artisan storage:link
```

*(Opsional)* Pastikan file `DESIGN.md` & `PRD.md` sudah ada di root project sebelum membuka chat baru di workspace `wuling-sales-app`.

---

## 2. Roadmap Eksekusi Bertahap (Metode RAD)
Saat bekerja di chat baru, kerjakan secara bertahap agar setiap modul bisa langsung diuji coba dan dicatat sebagai iterasi RAD untuk skripsi:

1. **Iterasi 1 — Database, `master_user` & RBAC:**
   * Buat migration `master_role` dan `master_user` (adaptasi DDL PostgreSQL dengan constraint `UNIQUE`, FK `roleID`, dan `remember_token`).
   * Konfigurasi `config/auth.php` agar provider `users` mengarah ke `App\Models\MasterUser`.
   * Implementasikan `FilamentUser` (`status === 'Active'`), `HasName`, mekanisme wajib ganti password (`flagInitialChangePassword`), dan `MasterUserPolicy` (`super_admin` only).
   * Buat seeder awal: 2 role (`Super Admin`, `Sales`) + akun demo masing-masing role.
2. **Iterasi 2 — Admin Katalog & Multi-Upload di Filament:**
   * Buat migration & model: `car_models`, `car_variants`, `car_specifications`, `car_colors`, `car_images`.
   * Buat `CarModelPolicy` (diizinkan untuk `super_admin` dan `sales`).
   * Buat Filament `MasterUserResource` (khusus `super_admin`) dan `CarModelResource` (dengan relation manager / repeater untuk varian, spesifikasi, warna, dan galeri multi-foto).
   * Sesuaikan `AdminPanelProvider` (Font `Poppins`, warna primary Wuling Red `#D90429`).
3. **Iterasi 3 — Katalog Publik Mobile-First (Blade + Tailwind):**
   * Pasang font `Poppins` dan token warna dari `DESIGN.md` pada layout Blade utama.
   * Bangun halaman `/` (Sticky mobile header, compact dark hero, horizontal scroll filter kategori, kartu mobil mobile-first).
   * Bangun halaman `/mobil/{slug}` (galeri foto interaktif per warna, pemilih varian dinamis update harga OTR, accordion spesifikasi, sticky bottom CTA bar di mobile).
   * Tambahkan fitur ringan: kalkulator simulasi kredit / tombol share WhatsApp *(jika disepakati masuk MVP)*.
4. **Iterasi 4 — Uji Coba & Kesiapan Laravel Cloud:**
   * Validasi RBAC (uji akun `sales` ditolak di `/admin/master-users`, akun `Pending` ditolak saat login).
   * Uji tampilan pada viewport HP (`375px`) dan desktop.
   * Siapkan seeder katalog Wuling contoh (*Air ev, BinguoEV, Cloud EV, Almaz RS, Alvez, Confero*) dan catatan deployment Laravel Cloud.

---

## 3. Prompt Siap Pakai untuk Chat Baru
Setelah Anda membuka folder project Laravel sebagai **Active Workspace** di chat baru, salin dan kirim prompt di bawah ini:

```text
Saya sudah melakukan setup awal project Laravel + PostgreSQL + Filament + Tailwind di workspace ini.

Tolong baca file `PRD.md` dan `DESIGN.md` di root project terlebih dahulu sebagai acuan utama arsitektur, skema database, RBAC, dan gaya desain (mobile-first adaptasi bmw + font Poppins + palet Wuling).

Prinsip kerja yang saya inginkan:
1. Jaga library tetap efektif dan ringan (jangan tambah package berat yang tidak perlu; gunakan Laravel Policy bawaan dengan tabel `master_role` & `master_user` untuk RBAC).
2. Kerjakan bertahap sesuai metode RAD.
3. Sebelum mulai menulis kode, cek terlebih dahulu versi Laravel, PHP, Filament, dan Tailwind yang terpasang di `composer.json` / `package.json`, lalu laporkan rencana eksekusi Iterasi 1 (Database `master_role`, `master_user`, Auth, RBAC Policy, dan Seeder) untuk kita mulai.
```

---

## 4. Template Catatan RAD untuk Bahan Penulisan Skripsi (Bab III & IV)
Agar nanti saat menyusun naskah skripsi Anda tidak lupa detail prosesnya, simpan catatan singkat setiap kali satu iterasi selesai:

| Tanggal | Iterasi / Modul | Hasil Prototipe | Feedback Klien (Sales Wuling) | Perbaikan / Revisi yang Dilakukan |
| :--- | :--- | :--- | :--- | :--- |
| *YYYY-MM-DD* | *Contoh: Iterasi 1 - Auth & RBAC* | *Login Filament + 3 role* | *Akun sales baru harus menunggu approval admin* | *Penambahan cek `status = 'Active'` di `canAccessPanel()`* |
| *YYYY-MM-DD* | *Contoh: Iterasi 2 - Katalog* | *Form CRUD Mobil & Foto* | *Perlu filter foto per warna unit* | *Penambahan relasi nullable `car_color_id` pada `car_images`* |
| *YYYY-MM-DD* | *Contoh: Iterasi 3 - UI Mobile* | *Katalog Publik di HP* | *Harga OTR varian sulit terlihat saat scroll* | *Penambahan sticky bottom bar di halaman detail mobile* |
