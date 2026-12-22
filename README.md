# JajanYuk – Website Rekomendasi Tempat Makan di Sekitar UMS

> *"Temukan Makanan Favoritmu, Yuk!"*

Platform web untuk menemukan tempat makan dalam radius ±3 km dari Universitas Muhammadiyah Surakarta (Pabelan, Gonilan, Kartasura, Mendungan): menu, harga, foto, jam buka, dan tautan Google Maps dalam satu tempat.

## Teknologi

- **Laravel 13** (PHP 8.3+, diuji dengan PHP 8.5)
- **Blade** + **Tailwind CSS v4** (lewat `laravel-vite-plugin`), font Poppins, ikon Font Awesome 6
- **MySQL 8** untuk lokal (Laragon/XAMPP), **SQLite** untuk preview Figma Make dan tes
- PHPUnit untuk feature/unit test

Warna tema: krem `#FFF9F2`, oranye hangat `#D97736`, cokelat `#8B4513`, aksen `#F5E6D3`, teks `#333333`.

## Fitur

**Pengunjung (tanpa login)**
- Daftar tempat Terbit (12 per halaman) dengan foto utama, rentang harga, kategori, status Buka/Tutup (WIB), dan rating.
- Pencarian nama tempat atau menu, filter kategori (lebih dari satu) dan harga min/maks per menu, urutan (terbaru, termurah, A–Z). Semua filter tersimpan di URL.
- **Peta JajanYuk** (`/peta`): peta buatan sendiri dengan Leaflet + OpenStreetMap (gratis, tanpa API key), berpusat di UMS (`-7.5513143, 110.7472515`) dengan lingkaran radius 3 km. Pin kustom per tempat (oranye = buka, abu-abu = tutup), popup berisi foto, harga, jarak dari UMS, tautan detail dan rute, daftar samping yang bisa dicari, serta tombol **Lokasi saya**.
- Detail tempat: galeri, peta mini dengan pin, tombol **Buka di Peta JajanYuk** (dan tetap ada **Buka di Google Maps**), deskripsi, alamat, jam per hari, menu per kategori ("Rp 12.000"), tanggal menu diperbarui, tombol **Buka di Google Maps** (fallback ke pencarian Maps), dan WhatsApp.

**Customer**: daftar/masuk, beri atau ubah rating 1–5 per menu (satu rating aktif per menu), riwayat rating.

**Pemilik toko**
- Daftar/masuk, kelola banyak tempat.
- Form data tempat + jam buka 7 hari (boleh disimpan sebagai draf), validasi tautan Google Maps, dan **titik lokasi** (klik peta, geser pin, atau tempel koordinat dari Google Maps).
- Unggah foto tempat (maks 5) dan makanan (maks 10): JPG/PNG ≤ 2 MB, dengan pratinjau, progres, dan galat per file.
- Kelola menu dan harga. Setelah terbit, perubahan langsung tayang. Menu terakhir tempat yang terbit tidak bisa dihapus.
- Checklist kelengkapan, kirim untuk diperiksa, tarik pengajuan, kirim ulang setelah ditolak, dan riwayat pengajuan.

**Admin**
- Ringkasan, antrean pengajuan (terlama dulu), pratinjau persis tampilan publik, setujui atau tolak dengan alasan (minimal 10 karakter). Keputusan dikunci sehingga admin kedua melihat "sudah diproses".
- Kelola semua tempat: input data awal tanpa pemilik, tetapkan pemilik, terbitkan langsung, sembunyikan atau terbitkan kembali, dan hapus (dengan konfirmasi).
- Kelola kategori (kategori yang masih dipakai tidak bisa dihapus), daftar pemilik dan customer, reset kata sandi, moderasi rating.

**Keamanan**: password di-hash, pembatasan login 5× per 15 menit, pesan galat umum, sesi 7 hari, Policy kepemilikan data, halaman 403/404/419/429/500 yang ramah. Isian form panjang disimpan di perangkat agar tidak hilang saat sesi habis.

### Keputusan atas Open Questions PRD

| OQ | Keputusan |
| --- | --- |
| 2 | Filter harga per menu. Pencarian mencakup nama tempat dan menu. Urutan default: terbaru terbit. |
| 3 | Kategori melekat pada menu. |
| 5 | Admin menetapkan pemilik untuk tempat data awal. |
| 6 | Satu pemilik boleh memiliki banyak tempat. |
| 7 | Setelah terbit, semua perubahan pemilik langsung tayang. |
| 8 | Saat Menunggu data dikunci. Pemilik bisa menarik pengajuan (kembali ke Draf). |
| 9 | Syarat kirim: nama, alamat, tautan Maps valid, jam 7 hari, ≥1 foto tempat, ≥1 menu. |
| 10 | Tanpa verifikasi email/lupa password. Admin me-reset kata sandi. |
| 11 | Satu rentang jam per hari. Jam tutup < jam buka berarti buka lewat tengah malam. |
| 13 | Nomor WhatsApp opsional. |
| 4 | Koordinat (latitude/longitude) diisi pemilik atau admin lewat pemilih titik di form. Radius 3 km hanya ditandai di peta, tidak memblokir penyimpanan. |

## Menjalankan secara lokal (MySQL)

```bash
composer install
pnpm install            # atau: npm install
cp .env.example .env    # PowerShell: Copy-Item .env.example .env
php artisan key:generate
```

Buat database:

```sql
CREATE DATABASE IF NOT EXISTS jajanyuk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sesuaikan `DB_*` di `.env`, lalu isi database dengan **salah satu** cara:

- **Migrasi + seeder** (disarankan): `php artisan migrate:fresh --seed`
- **Impor file SQL**: buka phpMyAdmin → database `jajanyuk` → *Import* → pilih `database/jajanyuk.sql`
  (atau `mysql -u root jajanyuk < database/jajanyuk.sql`). Isinya sama dengan hasil migrasi + seeder,
  termasuk tabel `migrations`, jadi `php artisan migrate` setelahnya tidak mengubah apa pun.
  File ini menghapus (DROP) lalu membuat ulang tabel, sehingga aman dipakai untuk mengganti database lama dari versi awal proyek.

Jika skema atau seeder berubah, perbarui `database/jajanyuk.sql` dengan menjalankan `php artisan migrate:fresh --seed`
lalu ekspor ulang dari phpMyAdmin.

Lanjutkan dengan:

```bash
php artisan storage:link
pnpm run build          # atau `pnpm run dev` saat mengembangkan
php artisan serve
```

Buka `http://localhost:8000`.

## Akun demo (password: `password`)

| Peran | Email | Login |
| --- | --- | --- |
| Admin | `admin@jajanyuk.test` | `/auth/admin/login` |
| Pemilik toko | `slamet@jajanyuk.test`, `sri@jajanyuk.test`, `dimas@jajanyuk.test` | `/auth/pemilik/login` |
| Customer | `mahasiswa@jajanyuk.test`, `rina@jajanyuk.test` | `/auth/customer/login` |

Titik pin di seeder adalah perkiraan di sekitar UMS (kecuali Soto Seger Mbok Giyem yang memakai titik dari tautan Google Maps), silakan koreksi lewat form tempat.

Seeder berisi 8 tempat Terbit (≥5 menu, jam, foto), 1 tempat Menunggu, 1 tempat Ditolak (dengan alasan), 1 draf tanpa pemilik, dan contoh rating.

## Tes

```bash
php artisan test
```

Mencakup filter dan pencarian, 404 untuk tempat non-Terbit, akses per peran, alur draf → tolak → ajukan ulang → setujui, keputusan ganda, validasi harga dan foto, aturan menu terakhir dan kategori, rating unik, serta perhitungan jam buka.

## Struktur penting

```
app/Http/Controllers/
  HomeController.php          # beranda + detail publik
  AuthController.php          # login/registrasi 3 peran
  Kelola/                     # tempat, foto, menu (pemilik & admin)
  Pemilik/PengajuanController # kirim / tarik pengajuan
  PetaController.php          # halaman /peta
  Admin/                      # pengajuan, tempat, kategori, pengguna, rating
app/Policies/TempatMakanPolicy.php
app/Support/JamOperasional.php
app/Support/Kampus.php        # titik pusat UMS + hitung jarak
resources/js/peta.js          # peta Leaflet (dimuat hanya di halaman yang butuh)
resources/views/              # layouts, components, home, tempat, kelola, admin, errors
```
