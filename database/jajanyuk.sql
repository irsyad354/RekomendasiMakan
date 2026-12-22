-- JajanYuk – dump database MySQL/MariaDB
-- Dibuat dari migrasi Laravel + DatabaseSeeder. Skema sama dengan `php artisan migrate:fresh --seed`.
-- Semua akun demo memakai password: password
-- Impor: phpMyAdmin -> pilih/buat database `jajanyuk` -> Import file ini,
--        atau CLI: mysql -u root jajanyuk < database/jajanyuk.sql
-- PERINGATAN: tabel lama dengan nama yang sama akan dihapus (DROP) lalu dibuat ulang.

SET NAMES utf8mb4;
SET time_zone = "+07:00";
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;

DROP TABLE IF EXISTS `ratings`;
DROP TABLE IF EXISTS `pengajuan`;
DROP TABLE IF EXISTS `menu`;
DROP TABLE IF EXISTS `foto_tempat`;
DROP TABLE IF EXISTS `jam_buka`;
DROP TABLE IF EXISTS `tempat_makan`;
DROP TABLE IF EXISTS `kategori`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `migrations`;

-- ------------------------------------------------------------
-- Struktur tabel
-- ------------------------------------------------------------
CREATE TABLE `migrations` (`id` int unsigned not null auto_increment primary key, `migration` varchar(255) not null, `batch` int not null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;
create table `users` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `email` varchar(255) not null, `email_verified_at` timestamp null, `password` varchar(255) not null, `role` enum('customer', 'pemilik_toko', 'admin') not null default 'customer', `no_telp` varchar(255) null, `remember_token` varchar(100) null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;
alter table `users` add unique `users_email_unique`(`email`);
create table `password_reset_tokens` (`email` varchar(255) not null, `token` varchar(255) not null, `created_at` timestamp null, primary key (`email`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;
create table `sessions` (`id` varchar(255) not null, `user_id` bigint unsigned null, `ip_address` varchar(45) null, `user_agent` text null, `payload` longtext not null, `last_activity` int not null, primary key (`id`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;
alter table `sessions` add index `sessions_user_id_index`(`user_id`);
alter table `sessions` add index `sessions_last_activity_index`(`last_activity`);
create table `cache` (`key` varchar(255) not null, `value` mediumtext not null, `expiration` bigint not null, primary key (`key`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;
alter table `cache` add index `cache_expiration_index`(`expiration`);
create table `cache_locks` (`key` varchar(255) not null, `owner` varchar(255) not null, `expiration` bigint not null, primary key (`key`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;
alter table `cache_locks` add index `cache_locks_expiration_index`(`expiration`);
create table `jobs` (`id` bigint unsigned not null auto_increment primary key, `queue` varchar(255) not null, `payload` longtext not null, `attempts` smallint unsigned not null, `reserved_at` int unsigned null, `available_at` int unsigned not null, `created_at` int unsigned not null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;
alter table `jobs` add index `jobs_queue_index`(`queue`);
create table `job_batches` (`id` varchar(255) not null, `name` varchar(255) not null, `total_jobs` int not null, `pending_jobs` int not null, `failed_jobs` int not null, `failed_job_ids` longtext not null, `options` mediumtext null, `cancelled_at` int null, `created_at` int not null, `finished_at` int null, primary key (`id`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;
create table `failed_jobs` (`id` bigint unsigned not null auto_increment primary key, `uuid` varchar(255) not null, `connection` varchar(255) not null, `queue` varchar(255) not null, `payload` longtext not null, `exception` longtext not null, `failed_at` timestamp not null default CURRENT_TIMESTAMP) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;
alter table `failed_jobs` add index `failed_jobs_connection_queue_failed_at_index`(`connection`, `queue`, `failed_at`);
alter table `failed_jobs` add unique `failed_jobs_uuid_unique`(`uuid`);
create table `kategori` (`id` bigint unsigned not null auto_increment primary key, `nama` varchar(100) not null, `slug` varchar(120) not null, `deskripsi` text null, `icon` varchar(100) null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;
alter table `kategori` add unique `kategori_nama_unique`(`nama`);
alter table `kategori` add unique `kategori_slug_unique`(`slug`);
create table `tempat_makan` (`id` bigint unsigned not null auto_increment primary key, `user_id` bigint unsigned null, `nama` varchar(150) not null, `slug` varchar(180) not null, `deskripsi` text null, `alamat` text null, `google_maps_url` text null, `no_telp` varchar(20) null, `status` enum('draft', 'menunggu', 'terbit', 'ditolak', 'disembunyikan') not null default 'draft', `menu_diperbarui_pada` timestamp null, `diterbitkan_pada` timestamp null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;
alter table `tempat_makan` add constraint `tempat_makan_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete set null;
alter table `tempat_makan` add unique `tempat_makan_slug_unique`(`slug`);
alter table `tempat_makan` add index `tempat_makan_status_index`(`status`);
create table `jam_buka` (`id` bigint unsigned not null auto_increment primary key, `tempat_makan_id` bigint unsigned not null, `hari` tinyint unsigned not null, `jam_buka` time null, `jam_tutup` time null, `tutup_seharian` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;
alter table `jam_buka` add constraint `jam_buka_tempat_makan_id_foreign` foreign key (`tempat_makan_id`) references `tempat_makan` (`id`) on delete cascade;
alter table `jam_buka` add unique `jam_buka_tempat_makan_id_hari_unique`(`tempat_makan_id`, `hari`);
create table `foto_tempat` (`id` bigint unsigned not null auto_increment primary key, `tempat_makan_id` bigint unsigned not null, `path` varchar(255) not null, `jenis` enum('tempat', 'makanan') not null default 'tempat', `urutan` int unsigned not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;
alter table `foto_tempat` add constraint `foto_tempat_tempat_makan_id_foreign` foreign key (`tempat_makan_id`) references `tempat_makan` (`id`) on delete cascade;
create table `menu` (`id` bigint unsigned not null auto_increment primary key, `tempat_makan_id` bigint unsigned not null, `kategori_id` bigint unsigned not null, `nama_menu` varchar(150) not null, `harga` int unsigned not null, `deskripsi` text null, `foto` varchar(255) null, `is_tersedia` tinyint(1) not null default '1', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;
alter table `menu` add constraint `menu_tempat_makan_id_foreign` foreign key (`tempat_makan_id`) references `tempat_makan` (`id`) on delete cascade;
alter table `menu` add constraint `menu_kategori_id_foreign` foreign key (`kategori_id`) references `kategori` (`id`) on delete restrict;
alter table `menu` add index `menu_tempat_makan_id_harga_index`(`tempat_makan_id`, `harga`);
create table `pengajuan` (`id` bigint unsigned not null auto_increment primary key, `tempat_makan_id` bigint unsigned not null, `user_id` bigint unsigned null, `status` enum('menunggu', 'disetujui', 'ditolak', 'ditarik') not null default 'menunggu', `alasan_penolakan` text null, `diperiksa_oleh` bigint unsigned null, `diperiksa_pada` timestamp null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;
alter table `pengajuan` add constraint `pengajuan_tempat_makan_id_foreign` foreign key (`tempat_makan_id`) references `tempat_makan` (`id`) on delete cascade;
alter table `pengajuan` add constraint `pengajuan_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete set null;
alter table `pengajuan` add constraint `pengajuan_diperiksa_oleh_foreign` foreign key (`diperiksa_oleh`) references `users` (`id`) on delete set null;
alter table `pengajuan` add index `pengajuan_status_index`(`status`);
create table `ratings` (`id` bigint unsigned not null auto_increment primary key, `user_id` bigint unsigned not null, `menu_id` bigint unsigned not null, `rating` tinyint unsigned not null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;
alter table `ratings` add constraint `ratings_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete cascade;
alter table `ratings` add constraint `ratings_menu_id_foreign` foreign key (`menu_id`) references `menu` (`id`) on delete cascade;
alter table `ratings` add unique `ratings_user_id_menu_id_unique`(`user_id`, `menu_id`);
alter table `tempat_makan` add `latitude` decimal(10, 7) null after `google_maps_url`;
alter table `tempat_makan` add `longitude` decimal(10, 7) null after `latitude`;

-- ------------------------------------------------------------
-- Data
-- ------------------------------------------------------------

-- migrations (11 baris)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_28_000001_create_kategori_table', 1),
(5, '2026_11_28_000002_create_tempat_makan_table', 1),
(6, '2026_11_28_000003_create_jam_buka_table', 1),
(7, '2026_11_28_000004_create_foto_tempat_table', 1),
(8, '2026_11_28_000005_create_menu_table', 1),
(9, '2026_11_28_000006_create_pengajuan_table', 1),
(10, '2026_11_28_000007_create_ratings_table', 1),
(11, '2026_11_29_000008_add_koordinat_to_tempat_makan_table', 1);

-- users (6 baris)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `no_telp`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator JajanYuk', 'admin@jajanyuk.test', NULL, '$2y$12$l881VzPOtqINVqHi3nX0HODW8TgXthytZpGBZNIssLsYFbgaPd63K', 'admin', '081200000001', NULL, '2026-11-30 20:38:24', '2026-11-30 20:38:24'),
(2, 'Pak Slamet', 'slamet@jajanyuk.test', NULL, '$2y$12$Dh1SDZi5CtytQweTY0eOnOKVt0XPpU5BdroPdTSYj91Ii9MLnx5se', 'pemilik_toko', '081234567890', NULL, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(3, 'Bu Sri Wahyuni', 'sri@jajanyuk.test', NULL, '$2y$12$glLqmJ/GoKdDyIOhMgvvGOVqnUq.eYe6OpCfqJwpOVBfND/MIT/Gy', 'pemilik_toko', '081327654321', NULL, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(4, 'Dimas Prasetyo', 'dimas@jajanyuk.test', NULL, '$2y$12$C1b1AplnBNUCP6NtdnP3K.8BFfyS.yNitFvPuyd/hjCOuExjidtcG', 'pemilik_toko', '085600112233', NULL, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(5, 'Budi Santoso', 'mahasiswa@jajanyuk.test', NULL, '$2y$12$QOdON86v1KvfI64NLTblSeNJF0KaoF97iIL/eGHK/lDuUPKkicsBK', 'customer', '085712345678', NULL, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(6, 'Rina Kusuma', 'rina@jajanyuk.test', NULL, '$2y$12$1OdjkwhXw9oS06/X6UW8nus5/m5KyBCsoE.eobJnSr7bZL53savJS', 'customer', NULL, NULL, '2026-11-30 20:38:25', '2026-11-30 20:38:25');

-- kategori (5 baris)
INSERT INTO `kategori` (`id`, `nama`, `slug`, `deskripsi`, `icon`, `created_at`, `updated_at`) VALUES
(1, 'Makanan Berat', 'makanan-berat', 'Nasi rames, masakan rumahan, dan porsi kenyang.', NULL, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(2, 'Aneka Ayam & Bebek', 'aneka-ayam-bebek', 'Ayam geprek, penyetan, ayam bakar, dan bebek goreng.', NULL, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(3, 'Mie & Bakso', 'mie-bakso', 'Mie ayam, bakso urat, mie pedas, dan kwetiau.', NULL, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(4, 'Camilan & Snack', 'camilan-snack', 'Gorengan, roti bakar, dimsum, dan jajanan sore.', NULL, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(5, 'Minuman & Kopi', 'minuman-kopi', 'Es teh jumbo, aneka jus, boba, dan racikan kopi.', NULL, '2026-11-30 20:38:25', '2026-11-30 20:38:25');

-- tempat_makan (11 baris)
INSERT INTO `tempat_makan` (`id`, `user_id`, `nama`, `slug`, `deskripsi`, `alamat`, `google_maps_url`, `no_telp`, `status`, `menu_diperbarui_pada`, `diterbitkan_pada`, `created_at`, `updated_at`, `latitude`, `longitude`) VALUES
(1, 2, 'Warung Makan Barokah UMS', 'warung-makan-barokah-ums', 'Warung legendaris mahasiswa UMS dengan masakan rumahan, sayur segar, dan prasmanan harga ramah kantong.\nSambal bawangnya juara.', 'Jl. Garuda Mas No. 12, Pabelan, Kartasura (500 m utara Kampus 2 UMS)', 'https://maps.app.goo.gl/UMSBarokah01', '081234567890', 'terbit', '2026-11-20 20:38:25', '2026-10-31 20:38:25', '2026-11-30 20:38:25', '2026-11-30 20:38:25', -7.547, 110.748),
(2, 3, 'Mie Ayam Bu Sri Gonilan', 'mie-ayam-bu-sri-gonilan', 'Mie ayam homemade dengan topping ayam kecap melimpah dan bakso urat kenyal. Porsi besar untuk mahasiswa.', 'Jl. Gonilan Raya No. 45, Gonilan, Kartasura, Sukoharjo', 'https://maps.app.goo.gl/MieAyamBuSri', '081327654321', 'terbit', '2026-11-22 20:38:25', '2026-11-05 20:38:25', '2026-11-30 20:38:25', '2026-11-30 20:38:25', -7.556, 110.739),
(3, 4, 'Geprek Kampus Mendungan', 'geprek-kampus-mendungan', 'Spesialis ayam geprek dengan level pedas 0–10 dan nasi sepuasnya untuk menu paket.', 'Jl. Mendungan No. 8, Pabelan, Kartasura (dekat gerbang belakang UMS)', 'https://www.google.com/maps/place/Universitas+Muhammadiyah+Surakarta', '085600112233', 'terbit', '2026-11-24 20:38:25', '2026-11-10 20:38:25', '2026-11-30 20:38:25', '2026-11-30 20:38:25', -7.5495, 110.7535),
(4, 2, 'Kopi Senja Pabelan', 'kopi-senja-pabelan', 'Kedai kopi tempat nugas dengan wifi kencang, colokan di setiap meja, dan camilan sore.', 'Jl. Ahmad Yani No. 157, Pabelan, Kartasura (seberang Kampus 1 UMS)', 'https://maps.app.goo.gl/KopiSenjaPbl', NULL, 'terbit', '2026-11-25 20:38:25', '2026-11-15 20:38:25', '2026-11-30 20:38:25', '2026-11-30 20:38:25', -7.5532, 110.7455),
(5, 3, 'Nasi Goreng Pak Kumis', 'nasi-goreng-pak-kumis', 'Nasi goreng, mie goreng, dan magelangan di atas arang. Buka malam hari.', 'Jl. Tanjung Anom No. 3, Gonilan, Kartasura', 'https://maps.app.goo.gl/NasgorPakKumis', '082133445566', 'terbit', '2026-11-26 20:38:25', '2026-11-18 20:38:25', '2026-11-30 20:38:25', '2026-11-30 20:38:25', -7.5585, 110.742),
(6, 4, 'Dimsum & Boba Corner', 'dimsum-boba-corner', 'Dimsum kukus aneka isi dan minuman boba brown sugar. Favorit untuk jajan sore.', 'Ruko Pabelan Indah Blok B2, Jl. A. Yani, Pabelan, Kartasura', 'https://maps.app.goo.gl/DimsumBobaCorner', '085600112233', 'terbit', '2026-11-28 20:38:26', '2026-11-22 20:38:25', '2026-11-30 20:38:25', '2026-11-30 20:38:26', -7.5525, 110.75),
(7, NULL, 'Soto Seger Mbok Giyem', 'soto-seger-mbok-giyem', 'Soto ayam kampung kuah bening khas Solo dengan aneka sate dan gorengan.', 'Jl. Slamet Riyadi No. 520, Kartasura (200 m dari Masjid UMS)', 'https://www.google.com/maps/place/Soto+Segeer+Mbok+Giyem+Kartasura/@-7.554973,110.6715488,13z/data=!4m10!1m2!2m1!1sSoto+Seger+Mbok+Giyem+Jl.+Slamet+Riyadi+No.+520,+Kartasura+(200+m+dari+Masjid+UMS)!3m6!1s0x2e7a156e7957651b:0xdddb348250958bab!8m2!3d-7.5549631!4d110.747798!15sClJTb3RvIFNlZ2VyIE1ib2sgR2l5ZW0gSmwuIFNsYW1ldCBSaXlhZGkgTm8uIDUyMCwgS2FydGFzdXJhICgyMDAgbSBkYXJpIE1hc2ppZCBVTVMpWk8iTXNvdG8gc2VnZXIgbWJvayBnaXllbSBqbCBzbGFtZXQgcml5YWRpIG5vIDUyMCBrYXJ0YXN1cmEgMjAwIG0gZGFyaSBtYXNqaWQgdW1zkgEPc290b19yZXN0YXVyYW50mgEkQ2hkRFNVaE5NRzluUzBWSlEwRm5TVU5DTW05eGJHeEJSUkFC4AEA-gEECAAQRQ!16s%2Fg%2F11fk7g9l78?entry=ttu&g_ep=EgoyMDI2MTEyMy4wIKXMDSoASAFQAw%3D%3D', NULL, 'terbit', '2026-11-17 20:38:26', '2026-10-21 20:38:26', '2026-11-30 20:38:26', '2026-11-30 20:38:26', -7.5549631, 110.747798),
(8, 2, 'Penyetan Mas Bro', 'penyetan-mas-bro', 'Lele, ayam, dan tahu tempe penyet dengan sambal terasi pedas nampol.', 'Jl. Kartasura–Pabelan No. 21, Kartasura', 'https://maps.app.goo.gl/PenyetanMasBro', '081234567890', 'terbit', '2026-11-29 20:38:26', '2026-11-27 20:38:26', '2026-11-30 20:38:26', '2026-11-30 20:38:26', -7.56, 110.751),
(9, 4, 'Salad Bowl Sehat', 'salad-bowl-sehat', 'Salad bowl dan rice bowl sehat untuk mahasiswa yang sedang diet.', 'Jl. Gonilan Gg. Melati No. 2, Gonilan, Kartasura', 'https://maps.app.goo.gl/SaladBowlSehat', NULL, 'menunggu', '2026-11-30 20:38:26', NULL, '2026-11-30 20:38:26', '2026-11-30 20:38:26', -7.5565, 110.7405),
(10, 3, 'Angkringan Lik Man', 'angkringan-lik-man', NULL, 'Pabelan', 'https://maps.app.goo.gl/AngkringanLikMan', NULL, 'ditolak', '2026-11-30 20:38:26', NULL, '2026-11-30 20:38:26', '2026-11-30 20:38:26', -7.548, 110.744),
(11, NULL, 'Bakmi Jowo Pak Gareng', 'bakmi-jowo-pak-gareng', 'Data awal, sedang dilengkapi admin.', 'Jl. Pabelan Raya, Kartasura', NULL, NULL, 'draft', NULL, NULL, '2026-11-30 20:38:26', '2026-11-30 20:38:26', NULL, NULL);

-- jam_buka (77 baris)
INSERT INTO `jam_buka` (`id`, `tempat_makan_id`, `hari`, `jam_buka`, `jam_tutup`, `tutup_seharian`, `created_at`, `updated_at`) VALUES
(1, 1, 0, '07:00', '21:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(2, 1, 1, '07:00', '21:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(3, 1, 2, '07:00', '21:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(4, 1, 3, '07:00', '21:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(5, 1, 4, '07:00', '21:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(6, 1, 5, '07:00', '21:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(7, 1, 6, NULL, NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(8, 2, 0, '09:00', '20:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(9, 2, 1, '09:00', '20:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(10, 2, 2, '09:00', '20:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(11, 2, 3, '09:00', '20:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(12, 2, 4, NULL, NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(13, 2, 5, '09:00', '20:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(14, 2, 6, '09:00', '20:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(15, 3, 0, '10:00', '22:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(16, 3, 1, '10:00', '22:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(17, 3, 2, '10:00', '22:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(18, 3, 3, '10:00', '22:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(19, 3, 4, '10:00', '22:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(20, 3, 5, '10:00', '22:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(21, 3, 6, '10:00', '22:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(22, 4, 0, '15:00', '01:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(23, 4, 1, '15:00', '01:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(24, 4, 2, '15:00', '01:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(25, 4, 3, '15:00', '01:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(26, 4, 4, '15:00', '01:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(27, 4, 5, '15:00', '01:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(28, 4, 6, '15:00', '01:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(29, 5, 0, NULL, NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(30, 5, 1, '17:00', '23:30', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(31, 5, 2, '17:00', '23:30', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(32, 5, 3, '17:00', '23:30', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(33, 5, 4, '17:00', '23:30', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(34, 5, 5, '17:00', '23:30', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(35, 5, 6, '17:00', '23:30', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(36, 6, 0, '11:00', '21:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(37, 6, 1, '11:00', '21:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(38, 6, 2, '11:00', '21:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(39, 6, 3, '11:00', '21:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(40, 6, 4, '11:00', '21:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(41, 6, 5, '11:00', '21:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(42, 6, 6, '11:00', '21:00', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:26'),
(43, 7, 0, '06:00', '13:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(44, 7, 1, '06:00', '13:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(45, 7, 2, '06:00', '13:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(46, 7, 3, '06:00', '13:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(47, 7, 4, '06:00', '13:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(48, 7, 5, '06:00', '13:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(49, 7, 6, '06:00', '13:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(50, 8, 0, '10:00', '22:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(51, 8, 1, '10:00', '22:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(52, 8, 2, '10:00', '22:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(53, 8, 3, '10:00', '22:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(54, 8, 4, '10:00', '22:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(55, 8, 5, NULL, NULL, 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(56, 8, 6, '10:00', '22:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(57, 9, 0, '08:00', '17:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(58, 9, 1, '08:00', '17:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(59, 9, 2, '08:00', '17:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(60, 9, 3, '08:00', '17:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(61, 9, 4, '08:00', '17:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(62, 9, 5, '08:00', '17:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(63, 9, 6, NULL, NULL, 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(64, 10, 0, '18:00', '02:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(65, 10, 1, '18:00', '02:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(66, 10, 2, '18:00', '02:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(67, 10, 3, '18:00', '02:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(68, 10, 4, '18:00', '02:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(69, 10, 5, '18:00', '02:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(70, 10, 6, '18:00', '02:00', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(71, 11, 0, NULL, NULL, 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(72, 11, 1, NULL, NULL, 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(73, 11, 2, NULL, NULL, 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(74, 11, 3, NULL, NULL, 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(75, 11, 4, NULL, NULL, 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(76, 11, 5, NULL, NULL, 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(77, 11, 6, NULL, NULL, 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26');

-- foto_tempat (15 baris)
INSERT INTO `foto_tempat` (`id`, `tempat_makan_id`, `path`, `jenis`, `urutan`, `created_at`, `updated_at`) VALUES
(1, 1, 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1200&q=75', 'tempat', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(2, 1, 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=75', 'tempat', 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(3, 2, 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&w=1200&q=75', 'tempat', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(4, 2, 'https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=1200&q=75', 'tempat', 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(5, 3, 'https://images.unsplash.com/photo-1626645738196-c2a7c87a8f58?auto=format&fit=crop&w=1200&q=75', 'tempat', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(6, 3, 'https://images.unsplash.com/photo-1598515214211-89d3c73ae83b?auto=format&fit=crop&w=1200&q=75', 'tempat', 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(7, 4, 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1200&q=75', 'tempat', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(8, 4, 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1200&q=75', 'tempat', 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(9, 5, 'https://images.unsplash.com/photo-1585032226651-759b368d7246?auto=format&fit=crop&w=1200&q=75', 'tempat', 0, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(10, 6, 'https://images.unsplash.com/photo-1606491956689-2ea866880c84?auto=format&fit=crop&w=1200&q=75', 'tempat', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(11, 6, 'https://images.unsplash.com/photo-1558857563-b371033873b8?auto=format&fit=crop&w=1200&q=75', 'tempat', 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(12, 7, 'https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=1200&q=75', 'tempat', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(13, 8, 'https://images.unsplash.com/photo-1562967914-608f82629710?auto=format&fit=crop&w=1200&q=75', 'tempat', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(14, 9, 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=1200&q=75', 'tempat', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(15, 10, 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1200&q=75', 'tempat', 0, '2026-11-30 20:38:26', '2026-11-30 20:38:26');

-- menu (51 baris)
INSERT INTO `menu` (`id`, `tempat_makan_id`, `kategori_id`, `nama_menu`, `harga`, `deskripsi`, `foto`, `is_tersedia`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'Ayam Geprek Sambal Bawang', 13000, 'Ayam krispi dengan ulekan cabai rawit dan lalapan.', 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?auto=format&fit=crop&w=400&q=75', 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(2, 1, 1, 'Nasi Telur Dadar Krispi', 8000, 'Telur dadar krispi mengembang dengan sambal kecap.', 'https://images.unsplash.com/photo-1525351484163-7529414344d8?auto=format&fit=crop&w=400&q=75', 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(3, 1, 1, 'Nasi Rames Sayur Lodeh', 10000, 'Nasi, sayur lodeh, tempe goreng, dan kerupuk.', 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=400&q=75', 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(4, 1, 4, 'Tempe Mendoan (3 pcs)', 5000, 'Mendoan hangat dengan sambal kecap.', NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(5, 1, 5, 'Es Teh Manis Jumbo', 3000, 'Teh melati khas Solo ukuran jumbo.', 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=400&q=75', 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(6, 1, 5, 'Es Jeruk Peras', 5000, NULL, NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(7, 2, 3, 'Mie Ayam Original', 10000, 'Mie kenyal, ayam kecap, sawi, dan pangsit.', 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&w=400&q=75', 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(8, 2, 3, 'Mie Ayam Bakso', 14000, 'Mie ayam dengan dua bakso urat.', NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(9, 2, 3, 'Bakso Urat Jumbo', 15000, 'Bakso urat besar dengan kuah kaldu sapi.', NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(10, 2, 3, 'Mie Ayam Ceker', 13000, NULL, NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(11, 2, 4, 'Pangsit Goreng', 6000, 'Lima pangsit goreng renyah.', 'https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=400&q=75', 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(12, 2, 5, 'Es Teh', 3000, NULL, NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(13, 3, 2, 'Paket Geprek + Nasi', 12000, 'Ayam geprek, nasi, dan es teh.', 'https://images.unsplash.com/photo-1626645738196-c2a7c87a8f58?auto=format&fit=crop&w=400&q=75', 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(14, 3, 2, 'Geprek Mozarella', 18000, 'Geprek dengan lelehan keju mozarella.', NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(15, 3, 2, 'Ayam Bakar Madu', 16000, NULL, 'https://images.unsplash.com/photo-1598515214211-89d3c73ae83b?auto=format&fit=crop&w=400&q=75', 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(16, 3, 1, 'Nasi Putih', 3000, NULL, NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(17, 3, 4, 'Kentang Goreng', 8000, NULL, NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(18, 3, 5, 'Es Lemon Tea', 5000, NULL, NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(19, 4, 5, 'Es Kopi Susu Gula Aren', 15000, 'Espresso, susu segar, dan gula aren.', 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=400&q=75', 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(20, 4, 5, 'Americano', 12000, NULL, 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=400&q=75', 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(21, 4, 5, 'Matcha Latte', 18000, NULL, NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(22, 4, 4, 'Roti Bakar Coklat Keju', 12000, NULL, NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(23, 4, 4, 'Pisang Goreng Madu', 10000, NULL, NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(24, 4, 3, 'Indomie Telur Kornet', 13000, 'Teman begadang mengerjakan tugas.', NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(25, 5, 1, 'Nasi Goreng Biasa', 12000, NULL, 'https://images.unsplash.com/photo-1585032226651-759b368d7246?auto=format&fit=crop&w=400&q=75', 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(26, 5, 1, 'Nasi Goreng Seafood', 17000, 'Udang, cumi, dan bakso ikan.', NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(27, 5, 1, 'Magelangan', 13000, 'Campuran nasi dan mie goreng.', NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(28, 5, 3, 'Mie Goreng Jawa', 12000, NULL, NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(29, 5, 3, 'Kwetiau Goreng', 14000, NULL, NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(30, 5, 5, 'Teh Hangat', 2500, NULL, NULL, 1, '2026-11-30 20:38:25', '2026-11-30 20:38:25'),
(31, 6, 4, 'Dimsum Ayam (4 pcs)', 12000, NULL, 'https://images.unsplash.com/photo-1606491956689-2ea866880c84?auto=format&fit=crop&w=400&q=75', 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(32, 6, 4, 'Dimsum Udang (4 pcs)', 15000, NULL, NULL, 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(33, 6, 4, 'Lumpia Kulit Tahu', 10000, NULL, NULL, 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(34, 6, 5, 'Boba Brown Sugar', 14000, NULL, 'https://images.unsplash.com/photo-1558857563-b371033873b8?auto=format&fit=crop&w=400&q=75', 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(35, 6, 5, 'Thai Tea', 10000, NULL, 'https://images.unsplash.com/photo-1541518763669-27fef04b14ea?auto=format&fit=crop&w=400&q=75', 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(36, 7, 1, 'Soto Ayam Kampung', 9000, 'Kuah bening, suwiran ayam kampung.', 'https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=400&q=75', 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(37, 7, 1, 'Soto Daging Sapi', 13000, NULL, NULL, 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(38, 7, 4, 'Sate Telur Puyuh', 3000, NULL, NULL, 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(39, 7, 4, 'Sate Usus', 2000, NULL, NULL, 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(40, 7, 4, 'Perkedel Kentang', 2000, NULL, NULL, 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(41, 7, 5, 'Es Teh Tawar', 2000, NULL, NULL, 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(42, 8, 2, 'Lele Penyet', 11000, NULL, NULL, 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(43, 8, 2, 'Ayam Penyet', 14000, NULL, 'https://images.unsplash.com/photo-1562967914-608f82629710?auto=format&fit=crop&w=400&q=75', 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(44, 8, 2, 'Bebek Goreng', 22000, 'Bebek goreng empuk dengan sambal korek.', NULL, 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(45, 8, 1, 'Tahu Tempe Penyet', 8000, NULL, NULL, 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(46, 8, 5, 'Es Teh Jumbo', 3000, NULL, NULL, 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(47, 9, 1, 'Chicken Salad Bowl', 22000, NULL, 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=400&q=75', 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(48, 9, 1, 'Rice Bowl Teriyaki', 18000, NULL, NULL, 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(49, 9, 5, 'Infused Water', 6000, NULL, NULL, 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(50, 10, 1, 'Nasi Kucing', 3000, NULL, NULL, 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(51, 10, 5, 'Wedang Jahe', 4000, NULL, NULL, 1, '2026-11-30 20:38:26', '2026-11-30 20:38:26');

-- pengajuan (9 baris)
INSERT INTO `pengajuan` (`id`, `tempat_makan_id`, `user_id`, `status`, `alasan_penolakan`, `diperiksa_oleh`, `diperiksa_pada`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'disetujui', NULL, 1, '2026-10-31 20:38:25', '2026-10-30 20:38:25', '2026-11-30 20:38:25'),
(2, 2, 3, 'disetujui', NULL, 1, '2026-11-05 20:38:25', '2026-11-04 20:38:25', '2026-11-30 20:38:25'),
(3, 3, 4, 'disetujui', NULL, 1, '2026-11-10 20:38:25', '2026-11-09 20:38:25', '2026-11-30 20:38:25'),
(4, 4, 2, 'disetujui', NULL, 1, '2026-11-15 20:38:25', '2026-11-14 20:38:25', '2026-11-30 20:38:25'),
(5, 5, 3, 'disetujui', NULL, 1, '2026-11-18 20:38:25', '2026-11-17 20:38:25', '2026-11-30 20:38:25'),
(6, 6, 4, 'disetujui', NULL, 1, '2026-11-22 20:38:26', '2026-11-21 20:38:26', '2026-11-30 20:38:26'),
(7, 8, 2, 'disetujui', NULL, 1, '2026-11-27 20:38:26', '2026-11-26 20:38:26', '2026-11-30 20:38:26'),
(8, 9, 4, 'menunggu', NULL, NULL, NULL, '2026-11-30 00:38:26', '2026-11-30 20:38:26'),
(9, 10, 3, 'ditolak', 'Alamat terlalu singkat dan belum ada patokan. Mohon tambahkan nama jalan dan deskripsi tempat.', 1, '2026-11-29 20:38:26', '2026-11-28 20:38:26', '2026-11-30 20:38:26');

-- ratings (39 baris)
INSERT INTO `ratings` (`id`, `user_id`, `menu_id`, `rating`, `created_at`, `updated_at`) VALUES
(1, 5, 1, 5, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(2, 6, 1, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(3, 5, 3, 5, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(4, 6, 4, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(5, 5, 5, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(6, 5, 7, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(7, 6, 7, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(8, 5, 9, 3, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(9, 6, 10, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(10, 5, 11, 5, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(11, 5, 13, 5, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(12, 6, 13, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(13, 5, 15, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(14, 6, 16, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(15, 5, 17, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(16, 5, 19, 3, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(17, 6, 19, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(18, 5, 21, 5, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(19, 6, 22, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(20, 5, 23, 5, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(21, 5, 25, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(22, 6, 25, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(23, 5, 27, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(24, 6, 28, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(25, 5, 29, 3, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(26, 5, 31, 5, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(27, 6, 31, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(28, 5, 33, 5, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(29, 6, 34, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(30, 5, 35, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(31, 5, 37, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(32, 6, 37, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(33, 5, 39, 3, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(34, 6, 40, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(35, 5, 41, 5, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(36, 5, 43, 5, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(37, 6, 43, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(38, 5, 45, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26'),
(39, 6, 46, 4, '2026-11-30 20:38:26', '2026-11-30 20:38:26');

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;
