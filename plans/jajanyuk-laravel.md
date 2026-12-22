# Rencana: JajanYuk, aplikasi Laravel penuh (PRD + fondasi zip)

## Tujuan
Mengganti workspace React/Vite saat ini dengan aplikasi **Laravel 13 (PHP)** yang lengkap, berdasarkan fondasi `JajanYuk-main.zip`. Seluruh fitur MVP di PRD (F-01 sampai F-12) dibangun, ditambah **akun customer dan rating per menu** dari zip (F-13, F-14, serta moderasi sederhana F-15). Aplikasi harus bisa dijalankan di preview Make. UI memakai tema krem terang dan oranye hangat, berbahasa Indonesia, dan mobile-first.

Stack mengikuti zip: Laravel 13, PHP, Blade, Tailwind CSS v4 lewat `laravel-vite-plugin`, font Poppins, ikon Font Awesome 6, dan MySQL untuk dijalankan lokal. Di preview Make dipakai SQLite.

## 1. Runtime dan bootstrap (skill make-verify-bootstrap)
- Hapus berkas React lama: `src/`, `index.html`, `vite.config.ts`, `tsconfig.json`, `package.json`, `pnpm-lock.yaml`, dan `public/` lama. Salin isi zip ke root workspace. Ganti `AGENTS.md` dan `CLAUDE.md` dengan versi Laravel yang menjelaskan struktur, perintah, dan cara preview.
- `.mise.toml`: tetap memakai node 22 + pnpm. Tambahkan `[env] _.path = ["~/.local/bin"]`.
- `.figma/make/setup` (idempoten): jika `php` belum ada, unduh biner PHP 8.4 statis dari static-php-cli (bundle "common" berisi pdo_sqlite, pdo_mysql, mbstring, openssl, fileinfo, tokenizer, xml, ctype, curl, gd) ke `~/.local/bin/php`. Jika `composer` belum ada, unduh `composer.phar` ke `~/.local/bin/composer`.
- `.figma/make/install`: menjalankan `composer install --no-interaction` dan `pnpm install`. Jika `.env` belum ada, salin `.env.example` lalu timpa dengan nilai Figma: `DB_CONNECTION=sqlite`, `SESSION_DRIVER=database`, `SESSION_SAME_SITE=none`, `SESSION_SECURE_COOKIE=true`, `APP_URL=$FIGMA_PUBLIC_URL`. Jika `APP_KEY` kosong, jalankan `php artisan key:generate`. Selanjutnya `touch database/database.sqlite`, `php artisan migrate --force` (seed hanya saat database baru), `php artisan storage:link`, dan `pnpm run build`.
- `.figma/make/dev`: `exec pnpm exec concurrently -k "vite build --watch" "php artisan serve --host=0.0.0.0 --port=$PORT"`. Perubahan Blade dan PHP langsung tampil saat refresh, dan CSS di-rebuild oleh mode watch.
- `dev.json`: `installOn` berisi `composer.json`, `composer.lock`, `package.json`, `database/migrations/**`, `database/seeders/**`. `restartOn` berisi `.env`, `config/**`, `bootstrap/app.php`, `routes/**`.
- `bootstrap/app.php`: tambahkan `$middleware->trustProxies(at: '*')` agar URL https di balik proxy preview benar.
- `.env.example` tetap berisi konfigurasi MySQL (Laragon/XAMPP) sesuai README.
- Verifikasi lewat `figma make verify-bootstrap` sampai hijau. Jika PHP statis gagal dipasang setelah dua kali perbaikan, tulis `.figma/make/SETUP_NOTES.md` dan laporkan ke user.
- Catatan deploy: `deploy.json` (`adapter: static`) tidak bisa menjalankan PHP. Tidak diubah; keterbatasan ini dilaporkan ke user.

## 2. Keputusan untuk Open Questions PRD (default yang dipakai)
| OQ | Keputusan |
| --- | --- |
| OQ-2 | Filter harga berlaku **per menu**: tempat tampil jika minimal satu menu cocok dengan semua filter, dan menu yang cocok ditandai di halaman detail. Pencarian mencakup nama tempat dan nama menu. Urutan default **terbaru diterbitkan**, dengan opsi urut "Harga termurah" dan "Nama A-Z". |
| OQ-3 | Kategori melekat pada **menu**. Kategori awal diambil dari seeder zip (5 kategori). |
| OQ-4 | Radius 3 km dinilai manual oleh admin, tanpa koordinat. |
| OQ-5 | Admin bisa **menetapkan pemilik** untuk tempat yang belum punya pemilik (dropdown pemilik di form admin). Tidak ada alur klaim mandiri. |
| OQ-6 | Satu pemilik boleh punya lebih dari satu tempat. |
| OQ-7 | Setelah Terbit, semua perubahan pemilik langsung tayang. Admin tetap bisa menyembunyikan. |
| OQ-8 | Saat status Menunggu, data tempat **dikunci** (read-only) bagi pemilik. Pemilik bisa memilih "Tarik pengajuan" yang mengembalikan status ke Draf. Dengan begitu admin selalu menyetujui versi yang ia lihat. |
| OQ-9 | Syarat kirim: nama, alamat, tautan Maps valid, jam 7 hari, minimal 1 foto tempat, dan minimal 1 menu. Foto JPG/PNG maksimal 2 MB, paling banyak 5 foto tempat, disimpan di disk `public`. |
| OQ-10 | Tanpa verifikasi email dan lupa password. Admin bisa me-reset password pemilik atau customer. |
| OQ-11 | Satu rentang jam per hari. Jika jam tutup lebih kecil dari jam buka, dianggap buka lewat tengah malam dan status dihitung dengan benar (WIB, `Asia/Jakarta`). |
| OQ-12 | Harga tunggal per menu, bilangan bulat. |
| OQ-13 | `no_telp` / WhatsApp opsional pada tempat makan, ditampilkan sebagai tautan wa.me. |

## 3. Skema database (revisi migrasi zip, langsung diubah karena belum rilis)
- `users`: `name`, `email` unik, `password`, `role` enum(`customer`, `pemilik_toko`, `admin`), `no_telp` nullable.
- `kategori`: tetap seperti zip.
- `tempat_makan`: `user_id` **nullable** (nullOnDelete), `nama`, `slug` unik, `deskripsi`, `alamat`, `google_maps_url` nullable, `no_telp` nullable, `status` enum(`draft`, `menunggu`, `terbit`, `ditolak`, `disembunyikan`) default `draft`, `menu_diperbarui_pada` timestamp nullable, `diterbitkan_pada` nullable, timestamps. Kolom `alasan_penolakan` dihapus karena alasan diambil dari pengajuan terakhir.
- `jam_buka`: `hari` tinyint 0-6 (0 = Senin), `jam_buka`, `jam_tutup`, `tutup_seharian`, unique(`tempat_makan_id`, `hari`).
- `foto_tempat`: `path`, `jenis` enum(`tempat`, `makanan`), `urutan` int. Foto utama adalah urutan terkecil berjenis tempat.
- `menu`: `harga` **unsignedInteger**, `is_tersedia`. Kategori memakai restrictOnDelete.
- `pengajuan`: `tempat_makan_id`, `user_id` (pengaju), `status` enum(`menunggu`, `disetujui`, `ditolak`, `ditarik`), `alasan_penolakan`, `diperiksa_oleh`, `diperiksa_pada`, timestamps.
- `ratings`: tetap seperti zip, dengan unique(`user_id`, `menu_id`).
- Ditambah tabel bawaan `sessions`, `cache`, dan `jobs` (sudah ada di zip).

Model: memperbarui model zip (casts, relasi, scope `terbit()`, accessor `rentangHarga`, `fotoUtama`, `isBukaSekarang()`, `mapsUrl` dengan fallback `https://www.google.com/maps/search/?api=1&query=nama+alamat`). Sebuah service kecil `App\Support\JamOperasional` menghitung status buka/tutup.

## 4. Rute dan fitur
### Publik (tanpa login)
- `GET /` beranda: hero dengan kolom cari, chip kategori (bisa pilih lebih dari satu), input harga min/max, urutan, jumlah hasil, tombol Reset, grid kartu 12 per halaman dengan `paginate()->withQueryString()`. Semua filter tercermin di URL lewat form GET. Validasi min > max atau input non-angka menampilkan pesan di bawah field tanpa menjalankan filter. Tersedia state kosong dan "tidak ada hasil" dengan tombol reset.
- Kartu tempat: foto utama (placeholder jika gagal dimuat, lewat `onerror` dan rasio tetap), nama, rentang harga, kategori, badge Buka/Tutup, rata-rata rating.
- `GET /tempat/{slug}` detail: galeri, deskripsi, alamat, jam per hari dengan hari ini disorot, status buka, tombol "Buka di Google Maps" (tab baru), WhatsApp, menu dikelompokkan per kategori dengan format "Rp 12.000", tanggal "Menu diperbarui", rating per menu (rata-rata dan jumlah), dan form beri/ubah rating untuk customer yang login. Tamu yang menekan rating diarahkan ke login lalu dikembalikan ke halaman ini. Tempat yang belum Terbit menghasilkan 404.
- Halaman error 404, 403, 419, dan 500 yang ramah, dengan tautan ke beranda.

### Autentikasi (memakai AuthController zip yang dirapikan)
- `/auth/pilih-peran`, lalu login dan registrasi customer, login dan registrasi pemilik, serta login admin (tanpa registrasi).
- Password minimal 8 karakter dengan konfirmasi, email unik, dan pesan galat umum. Rate limit `throttle:5,15` pada POST login. Session lifetime 7 hari (`SESSION_LIFETIME=10080`). Redirect `intended` dipakai, dan isi form yang belum disimpan dipulihkan saat sesi habis (419) lewat `old()`.

### Customer (`role:customer`)
- `/customer/dashboard`: riwayat rating milik sendiri dengan opsi ubah atau hapus.
- `POST /menu/{menu}/rating` memakai updateOrCreate (1-5). `DELETE` untuk menghapus.

### Pemilik (`role:pemilik_toko`, dengan Policy kepemilikan)
- `/pemilik/dashboard`: daftar tempat milik sendiri beserta badge status, alasan penolakan terakhir, dan tombol aksi.
- `/pemilik/tempat/create|{id}/edit`: form data tempat dan jam 7 hari. Tombol "Simpan Draf" melonggarkan validasi; validasi ketat baru berlaku saat kirim. Tautan Maps divalidasi dengan regex domain Google Maps (FR-07.2).
- Foto: unggah banyak file (jpg/png, maks 2 MB per file, maks 5 foto tempat), pratinjau di sisi klien, progres unggah lewat fetch/XHR dengan JS ringan di `resources/js/app.js`, serta hapus dan atur foto utama. Galat ditampilkan per file, dan file lain tetap tersimpan.
- Menu: CRUD (nama, harga integer > 0, kategori, deskripsi, foto, tersedia). Menu terakhir pada tempat Terbit tidak bisa dihapus (FR-08.3). Setiap perubahan memperbarui `menu_diperbarui_pada`.
- Pengajuan: checklist kelengkapan, tombol "Kirim untuk diperiksa" (nonaktif jika belum lengkap, dengan field yang kurang ditampilkan), tombol "Tarik pengajuan", kirim ulang setelah Ditolak, dan tabel riwayat pengajuan.
- Data tempat terkunci selama status Menunggu.

### Admin (`role:admin`, prefix `/admin`)
- Dashboard: statistik dan pengajuan terbaru.
- `/admin/pengajuan`: daftar pengajuan Menunggu, terlama lebih dulu. Halaman detail memakai partial yang sama dengan halaman publik (FR-11.2). Admin bisa Setujui atau Tolak dengan alasan minimal 10 karakter. Keputusan diproses dalam transaksi `lockForUpdate`; jika status sudah bukan menunggu, tampil flash "Pengajuan ini sudah diproses".
- `/admin/tempat`: daftar semua tempat dengan filter status, CRUD lengkap (termasuk tanpa pemilik atau menetapkan pemilik), Terbitkan langsung, Sembunyikan, Terbitkan kembali, dan Hapus dengan modal konfirmasi. Menu tiap tempat dikelola lewat controller dan form yang sama dengan pemilik (controller dengan namespace admin).
- `/admin/kategori`: CRUD. Kategori yang masih dipakai tidak bisa dihapus dan menampilkan pesan.
- `/admin/pemilik`: nama, email, tanggal daftar, tempat yang dikelola, dan reset password.
- `/admin/customer` dan `/admin/rating`: daftar dan hapus rating (moderasi).

Otorisasi: `RoleMiddleware` dari zip ditambah `TempatMakanPolicy` (pemilik hanya data miliknya; admin semua). Validasi memakai Form Request.

## 5. Desain UI (tema ringan JajanYuk)
- Token Tailwind v4 di `resources/css/app.css` `@theme`: `--color-cream: #FFF9F2` (latar), `--color-accent: #F5E6D3`, `--color-primary: #D97736`, `--color-primary-dark: #B85E22`, `--color-secondary: #8B4513`, `--color-ink: #333333`. Kartu putih dengan border krem tipis, radius 16-20px, bayangan sangat halus, dan banyak ruang kosong.
- Poppins lewat `bunny('Poppins')` di `laravel-vite-plugin`, dan `@fortawesome/fontawesome-free` lewat npm (menggantikan CDN Tailwind dan CDN FA di layout zip).
- Layout: `layouts/app` (publik, navbar sticky, tombol Masuk tunggal, footer), `layouts/panel` (sidebar untuk pemilik/admin yang menjadi drawer di ponsel). Komponen Blade: `x-badge-status`, `x-kartu-tempat`, `x-flash`, `x-input`, `x-modal-konfirmasi`, `x-empty-state`.
- Foto hero dan placeholder: dibuat satu kali dengan `generate_image` (suasana warung makan mahasiswa yang terang), lalu disimpan di `public/images/`. Foto seeder memakai URL Unsplash dari zip, dengan fallback placeholder.

## 6. Seeder
Akun dari zip (admin, slamet, mahasiswa, semua dengan password `password`), 5 kategori, sekitar 8 tempat makan Terbit di sekitar UMS (Pabelan, Gonilan, Kartasura) dengan minimal 5 menu, jam buka, dan foto per tempat, ditambah 1 tempat Menunggu, 1 tempat Ditolak (dengan riwayat pengajuan), 1 tempat tanpa pemilik buatan admin, dan beberapa rating.

## 7. Pengujian dan verifikasi
- Feature test PHPUnit (`php artisan test`), dengan memperbarui `JajanYukFoundationTest`:
  - publik hanya melihat tempat Terbit, dan tempat non-Terbit menghasilkan 404;
  - pencarian nama menu dan nama tempat, filter harga per menu, filter kategori, serta validasi min > max;
  - akses: tamu dan pemilik ke `/admin` ditolak, pemilik ke tempat pemilik lain mendapat 403;
  - alur pengajuan: kirim, tolak dengan alasan, kirim ulang, setujui; keputusan ganda menampilkan "sudah diproses";
  - menu terakhir pada tempat Terbit tidak bisa dihapus, dan harga 0 atau desimal ditolak;
  - kategori yang dipakai tidak bisa dihapus;
  - rating: updateOrCreate unik per user dan menu, dan hanya role customer;
  - status buka/tutup termasuk lewat tengah malam (unit test).
- `figma make verify-bootstrap` hijau, lalu satu kali cek preview: beranda tampil dan login di dalam iframe berhasil (memastikan cookie SameSite=None).
- `vendor/bin/pint` untuk format PHP.

## 8. Risiko
- Biner PHP statis atau ekstensinya bisa saja tidak tersedia. Cadangannya adalah versi lain dari static-php-cli; jika tetap gagal, ditulis SETUP_NOTES.
- Cookie sesi di dalam iframe preview: ditangani dengan SameSite=None + Secure + trustProxies.
- Tombol deploy Make tidak mendukung Laravel. Untuk demo dipakai preview Make atau dijalankan lokal mengikuti README (MySQL).

## 9. Penyerahan
README diperbarui (instalasi lokal MySQL, akun demo, daftar fitur, dan keputusan OQ di atas). Commit akhir dibuat lewat `figma make versions create`.
