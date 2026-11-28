# Dokumentasi Arsitektur & Alur Sistem JajanYuk

Dokumentasi ini merangkum perancangan teknis fondasi project **JajanYuk – Website Rekomendasi Tempat Makan di Sekitar UMS**.

---

## 1. Identitas & Batasan Sistem
- **Nama Aplikasi:** JajanYuk
- **Judul:** Website Rekomendasi Tempat Makan di Sekitar UMS
- **Tagline:** Temukan Makanan Favoritmu, Yuk!
- **Radius Lokasi:** Sekitar 3 km dari Universitas Muhammadiyah Surakarta (Pabelan, Gonilan, Kartasura, Mendungan).
- **Format Peta:** Menggunakan alamat teks lengkap dan tautan langsung Google Maps (tanpa peta interaktif).
- **Mekanisme Rating:** Rating (skala 1-5) diberikan per-menu makanan, bukan keseluruhan tempat makan. 1 customer hanya memiliki 1 rating aktif per menu (dapat diperbarui).

---

## 2. Matriks Hak Akses & Peran Pengguna

| Fitur / Aksi | Customer (Publik / Login) | Pemilik Toko | Admin |
| :--- | :---: | :---: | :---: |
| Jelajah Tempat Makan & Menu | ✅ (Tanpa Login) | ✅ | ✅ |
| Cari & Filter Kategori/Harga | ✅ (Tanpa Login) | ✅ | ✅ |
| Lihat Rating Menu | ✅ (Tanpa Login) | ✅ | ✅ |
| Beri / Ubah Rating Menu | ✅ (Wajib Login) | ❌ | ❌ |
| Registrasi Akun Mandiri | ✅ (Publik) | ✅ (Publik) | ❌ (Internal) |
| Kelola Tempat Makan Sendiri | ❌ | ✅ | ✅ (Semua Tempat) |
| Kelola Menu & Harga Sendiri | ❌ | ✅ (Langsung Terbit) | ✅ (Semua Menu) |
| Kelola Jam Operasional | ❌ | ✅ (Milik Sendiri) | ✅ (Semua Tempat) |
| Ajukan Verifikasi Tempat | ❌ | ✅ (Termasuk Ajukan Ulang) | ❌ |
| Setujui / Tolak Pengajuan | ❌ | ❌ | ✅ |
| Kelola Akun Pemilik Toko | ❌ | ❌ | ✅ |

---

## 3. Relasi Entitas Database (Entity Relationship)

```mermaid
erDiagram
    users ||--o{ tempat_makan : "memiliki (pemilik)"
    users ||--o{ ratings : "memberikan (customer)"
    users ||--o{ pengajuan : "mengajukan (pemilik)"
    users ||--o{ pengajuan : "memverifikasi (admin)"

    kategori ||--o{ menu : "mengelompokkan"

    tempat_makan ||--o{ menu : "menyediakan"
    tempat_makan ||--o{ jam_buka : "memiliki jadwal"
    tempat_makan ||--o{ foto_tempat : "memiliki galeri"
    tempat_makan ||--o{ pengajuan : "memiliki riwayat"

    menu ||--o{ ratings : "memiliki ulasan"
```

### Penjelasan Constraints:
1. `ratings`: Memiliki unique constraint composite `['user_id', 'menu_id']` untuk memastikan satu pengguna customer hanya memiliki satu rating aktif per menu.
2. `tempat_makan.user_id`: Foreign key ke `users(id)` dengan `cascadeOnDelete`.
3. `menu.kategori_id`: Foreign key ke `kategori(id)` dengan `restrictOnDelete`.
4. `pengajuan.tempat_makan_id`: Foreign key ke `tempat_makan(id)` dengan `cascadeOnDelete`.

---

## 4. Alur Autentikasi & Navigasi
1. Pengunjung masuk ke halaman utama (`/`). Di pojok kanan atas hanya terdapat satu tombol **Login**.
2. Mengklik tombol Login mengarahkan pengunjung ke `/auth/pilih-peran` untuk memilih salah satu dari 3 jenis akun:
   - **Customer** -> `/auth/customer/login`
   - **Pemilik Toko** -> `/auth/pemilik/login`
   - **Admin** -> `/auth/admin/login`
3. Halaman registrasi publik tersedia untuk Customer (`/auth/customer/register`) dan Pemilik Toko (`/auth/pemilik/register`). Administrator tidak memiliki registrasi publik.
4. Setelah login berhasil, pengguna diarahkan ke dashboard masing-masing peran melalui middleware `role`.

---

## 5. Rencana Pembagian Cabang Pengembangan (Branches)

| Branch Git | Tanggung Jawab Anggota | Modul Utama |
| :--- | :--- | :--- |
| `main` | Integrasi & Fondasi Bersama | Skema DB, Layout Blade, Routing Dasar, Autentikasi |
| `feature/tempat-makan` | Anggota 1 | CRUD Tempat Makan, Upload Galeri Foto, Alamat & Maps |
| `feature/menu-rating` | Anggota 2 | CRUD Menu & Kategori, Logika Rating Menu (1-5) |
| `feature/jam-pengajuan` | Anggota 3 | CRUD Jam Buka/Tutup, Alur Pengajuan & Verifikasi Admin |
