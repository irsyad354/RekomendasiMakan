# JajanYuk – Laravel

Website rekomendasi tempat makan sekitar UMS. Laravel 13 (PHP 8.5), Blade, Tailwind CSS v4 (via `laravel-vite-plugin`), Font Awesome, Poppins. UI berbahasa Indonesia.

## Menjalankan di Figma Make

- PHP dan Composer dipasang di `~/.local/bin` oleh `.figma/make/setup` (biner statis static-php-cli).
- `.figma/make/install`: `composer install`, `pnpm install`, siapkan `.env` (SQLite, cookie `SameSite=None; Secure`), migrasi + seeder, `storage:link`, `pnpm run build`.
- `.figma/make/dev`: `vite build --watch` + `php artisan serve` pada `$PORT`. Server sudah berjalan otomatis, jangan dijalankan manual.
- Perubahan PHP/Blade langsung berlaku saat halaman dimuat ulang. Perubahan migrasi/seeder memicu install ulang.

## Perintah

- Tes: `php artisan test`
- Format PHP: `vendor/bin/pint`
- Reset data demo: `php artisan migrate:fresh --seed`

## Struktur

- `routes/web.php`: publik, auth (3 peran), `customer`, `pemilik`, `kelola` (pemilik + admin, dibatasi `TempatMakanPolicy`), `admin`.
- `app/Http/Controllers/Kelola/*`: form tempat, jam buka, foto, menu (dipakai pemilik & admin).
- `app/Models/TempatMakan.php`: status (`draft`, `menunggu`, `terbit`, `ditolak`, `disembunyikan`), `kekurangan()`, fallback Maps.
- `app/Support/Kampus.php`: koordinat UMS (`-7.551314303484081, 110.7472514662866`), radius 3 km, jarak haversine.
- Peta: `PetaController` (`/peta`), `resources/js/peta.js` (Leaflet, dimuat dinamis lewat `[data-peta]` dengan mode `peta`/`mini`/`picker`), gaya pin di `resources/css/app.css`. Ubin OpenStreetMap (CARTO Voyager), tanpa API key.
- `app/Support/JamOperasional.php`: status buka/tutup (WIB, lewat tengah malam).
- `resources/views/layouts/{app,panel}.blade.php`, komponen di `resources/views/components`.
- Token tema di `resources/css/app.css` (`@theme`): krem `#FFF9F2`, oranye `#D97736`, cokelat `#8B4513`.
- Global CSS diletakkan di `@layer base`/`@layer components` agar utilitas Tailwind tetap menang.
