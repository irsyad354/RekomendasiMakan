# JajanYuk – Website Rekomendasi Tempat Makan di Sekitar UMS

> **Tagline:** *"Temukan Makanan Favoritmu, Yuk!"*

**JajanYuk** adalah platform website rekomendasi tempat makan berbasis web yang berfokus pada radius sekitar **3 km dari Universitas Muhammadiyah Surakarta (UMS)**, mencakup wilayah Pabelan, Kartasura, Gonilan, Mendungan, dan sekitarnya. Aplikasi ini dirancang khusus untuk memudahkan mahasiswa UMS dan masyarakat sekitar menemukan kuliner nikmat, murah, terverifikasi, serta melihat rating jujur untuk setiap menu makanan.

---

## 📌 Daftar Isi
1. [Tujuan Aplikasi](#tujuan-aplikasi)
2. [Teknologi yang Digunakan](#teknologi-yang-digunakan)
3. [Peran Pengguna (User Roles)](#peran-pengguna-user-roles)
4. [Persyaratan Sistem](#persyaratan-sistem)
5. [Panduan Instalasi & Menjalankan Project](#panduan-instalasi--menjalankan-project)
6. [Konfigurasi Database & Migration](#konfigurasi-database--migration)
7. [Akun Demo Default](#akun-demo-default)
8. [Struktur Branch GitHub & Pembagian Tugas](#struktur-branch-github--pembagian-tugas)
9. [Dokumentasi Tambahan](#dokumentasi-tambahan)

---

## 🎯 Tujuan Aplikasi
1. Membantu mahasiswa UMS menemukan tempat makan terdekat tanpa bingung mencari informasi dari mulut ke mulut.
2. Memberikan transparansi daftar menu, variasi harga, jam buka/tutup, dan tautan rute Google Maps tanpa peta interaktif yang berat.
3. Memberikan sistem rating transparan per-menu makanan (bukan hanya rating keseluruhan tempat makan), di mana 1 customer memiliki 1 rating aktif per menu.
4. Memberdayakan pemilik warung makan/UMKM di sekitar kampus UMS untuk mempublikasikan tempat makan dan mengelola menu mereka secara mandiri.

---

## 🛠️ Teknologi yang Digunakan
- **Framework Backend:** Laravel 13 (PHP 8.5)
- **Bahasa Pemrograman:** PHP & JavaScript
- **Database:** MySQL 8.0
- **Template Engine:** Laravel Blade
- **Styling UI:** Tailwind CSS (dengan identitas visual warna JajanYuk)
- **Font & Icon:** Font Poppins & Font Awesome 6
- **Version Control:** Git & GitHub

### Identitas Visual Warna:
- **Primary:** `#D97736` (Warm Orange)
- **Secondary:** `#8B4513` (Saddle Brown)
- **Accent:** `#F5E6D3` (Cream Accent)
- **Background:** `#FFF9F2` (Warm Cream White)
- **Text:** `#333333` (Charcoal Ink)
- **White:** `#FFFFFF`

---

## 👥 Peran Pengguna (User Roles)

### 1. Customer (Mahasiswa & Umum)
- Dapat menjelajahi beranda dan mencari tempat makan/menu tanpa perlu login.
- Dapat melihat detail tempat makan, jam buka, foto, daftar menu, dan rating menu tanpa login.
- Wajib melakukan login / registrasi akun Customer hanya saat ingin memberikan atau mengubah rating menu makanan.
- 1 customer hanya memiliki 1 rating aktif per menu (dapat diperbarui).

### 2. Pemilik Toko (Mitra Kuliner)
- Dapat melakukan registrasi publik dan login khusus peran Pemilik Toko.
- Mengelola data tempat makan miliknya (deskripsi, alamat, link Google Maps, galeri foto).
- Mengelola jam operasional per hari (jam buka, jam tutup, status libur).
- Mengelola daftar menu, kategori, harga, dan ketersediaan menu.
- Mengajukan tempat makan ke admin untuk diverifikasi/diterbitkan (serta dapat mengajukan ulang jika ditolak).
- Perubahan menu dan harga pada tempat makan yang sudah terbit langsung tampil tanpa memerlukan persetujuan admin kembali.

### 3. Admin (Pengelola Sistem)
- Tidak memiliki registrasi publik (hanya akun yang didaftarkan langsung ke database).
- Dapat login khusus peran Administrator.
- Memverifikasi (menyetujui / menolak) pengajuan tempat makan baru dari pemilik toko dengan catatan.
- Mengelola seluruh data tempat makan, menu, kategori, jam buka, dan akun pemilik toko.

---

## ⚙️ Persyaratan Sistem
Sebelum menjalankan project, pastikan komputer Anda telah terinstal:
- PHP >= 8.2 (Direkomendasikan PHP 8.3 / 8.5) dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `curl`.
- Composer >= 2.x
- MySQL Server (misal via Laragon atau XAMPP)
- Git

---

## 🚀 Panduan Instalasi & Menjalankan Project

### 1. Clone Repository
```bash
git clone https://github.com/<kelompok>/JajanYuk.git
cd JajanYuk
```

### 2. Install Dependensi PHP
```bash
composer install
```

### 3. Siapkan File Environment (.env)
Salin `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
*(Di Windows PowerShell: `Copy-Item .env.example .env`)*

Lalu buat Application Key:
```bash
php artisan key:generate
```

---

## 🗄️ Konfigurasi Database & Migration

### 1. Buat Database MySQL
Buka MySQL client (HeidiSQL, phpMyAdmin, atau MySQL CLI) dan buat database baru bernama `jajanyuk`:
```sql
CREATE DATABASE IF NOT EXISTS jajanyuk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Konfigurasi pada `.env`
Pastikan pengaturan database pada file `.env` sudah sesuai:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jajanyuk
DB_USERNAME=root
DB_PASSWORD=
```
*(Sesuaikan password jika MySQL lokal Anda menggunakan password).*

### 3. Jalankan Migrasi & Seeder Awal
Jalankan perintah berikut untuk membuat seluruh tabel dan mengisinya dengan data awal:
```bash
php artisan migrate:fresh --seed
```

Tabel yang dibuat:
1. `users` (Menyimpan data pengguna dengan atribut role `customer`, `pemilik_toko`, `admin`)
2. `kategori` (Kategori kuliner: Makanan Berat, Ayam & Bebek, Mie & Bakso, dll.)
3. `tempat_makan` (Data tempat makan, alamat, link Google Maps, status publikasi)
4. `jam_buka` (Jadwal operasional per hari)
5. `foto_tempat` (Galeri foto tempat makan)
6. `menu` (Daftar makanan & minuman, harga, foto, kategori)
7. `pengajuan` (Riwayat pengajuan verifikasi tempat makan ke admin)
8. `ratings` (Rating menu makanan dari customer, unique constraint `[user_id, menu_id]`)

### 4. Jalankan Server Lokal
```bash
php artisan serve
```
Buka browser dan akses: `http://localhost:8000`

---

## 🔑 Akun Demo Default (Hasil Seeder)

Untuk mempermudah pengujian alur peran, seeder telah menyediakan 3 akun awal:

| Peran | Email | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@jajanyuk.test` | `password` | Login via `/auth/admin/login` |
| **Pemilik Toko** | `slamet@jajanyuk.test` | `password` | Login via `/auth/pemilik/login` |
| **Customer** | `mahasiswa@jajanyuk.test` | `password` | Login via `/auth/customer/login` |

---

## 🌿 Struktur Branch GitHub & Pembagian Tugas

Project ini menggunakan 1 repository bersama dengan 4 branch utama:

```mermaid
gitGraph
   commit id: "Inisialisasi Fondasi (main)"
   branch feature/tempat-makan
   checkout feature/tempat-makan
   commit id: "CRUD Tempat Makan"
   checkout main
   branch feature/menu-rating
   checkout feature/menu-rating
   commit id: "CRUD Menu & Rating"
   checkout main
   branch feature/jam-pengajuan
   checkout feature/jam-pengajuan
   commit id: "CRUD Jam & Pengajuan"
   checkout main
   merge feature/tempat-makan
   merge feature/menu-rating
   merge feature/jam-pengajuan
```

### 1. `main`
- **Tanggung Jawab:** Fondasi project, konfigurasi awal, skema database, model Eloquent, rute dasar, template Blade, dan hasil integrasi akhir.
- **Aturan:** Tidak melakukan push langsung fitur yang belum teruji ke branch `main`. Semua fitur baru masuk melalui Pull Request (PR).

### 2. `feature/tempat-makan` (Anggota 1)
- **Fokus Fitur:**
  - CRUD Tempat Makan untuk Pemilik Toko.
  - Upload dan pengelolaan galeri foto tempat makan (`foto_tempat`).
  - Pengelolaan data alamat dan tautan Google Maps.
  - Manajemen status draft tempat makan.

### 3. `feature/menu-rating` (Anggota 2)
- **Fokus Fitur:**
  - CRUD Menu Makanan & Minuman untuk Pemilik Toko.
  - CRUD Kategori Makanan untuk Admin.
  - Update langsung menu dan harga pada tempat yang sudah terbit tanpa perlu persetujuan admin.
  - Fitur Customer memberikan atau memperbarui rating (1-5) pada setiap menu makanan (unique `user_id` + `menu_id`).

### 4. `feature/jam-pengajuan` (Anggota 3)
- **Fokus Fitur:**
  - CRUD Jam Operasional Buka/Tutup per hari untuk Pemilik Toko.
  - Alur pengajuan verifikasi tempat makan dari Pemilik Toko ke Admin.
  - Fitur pengajuan ulang tempat makan jika sebelumnya ditolak.
  - Fitur persetujuan (approve) dan penolakan (reject) disertai catatan alasan oleh Admin.

---

## 📚 Dokumentasi Tambahan
Arsitektur teknis dan detail perancangan dapat dilihat pada folder `docs/`:
- `docs/arsitektur-dan-alur-sistem.md`: Ringkasan skema entitas, rute, dan batasan hak akses.
