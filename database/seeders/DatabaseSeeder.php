<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Pengajuan;
use App\Models\Rating;
use App\Models\TempatMakan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    private const U = 'https://images.unsplash.com/';

    public function run(): void
    {
        // 1. Akun demo (password: "password")
        $admin = User::firstOrCreate(['email' => 'admin@jajanyuk.test'], [
            'name' => 'Administrator JajanYuk', 'password' => 'password', 'role' => 'admin', 'no_telp' => '081200000001',
        ]);
        $slamet = User::firstOrCreate(['email' => 'slamet@jajanyuk.test'], [
            'name' => 'Pak Slamet', 'password' => 'password', 'role' => 'pemilik_toko', 'no_telp' => '081234567890',
        ]);
        $sri = User::firstOrCreate(['email' => 'sri@jajanyuk.test'], [
            'name' => 'Bu Sri Wahyuni', 'password' => 'password', 'role' => 'pemilik_toko', 'no_telp' => '081327654321',
        ]);
        $dimas = User::firstOrCreate(['email' => 'dimas@jajanyuk.test'], [
            'name' => 'Dimas Prasetyo', 'password' => 'password', 'role' => 'pemilik_toko', 'no_telp' => '085600112233',
        ]);
        $customer = User::firstOrCreate(['email' => 'mahasiswa@jajanyuk.test'], [
            'name' => 'Budi Santoso', 'password' => 'password', 'role' => 'customer', 'no_telp' => '085712345678',
        ]);
        $rina = User::firstOrCreate(['email' => 'rina@jajanyuk.test'], [
            'name' => 'Rina Kusuma', 'password' => 'password', 'role' => 'customer',
        ]);

        // 2. Kategori (melekat pada menu)
        $kat = [];
        foreach ([
            ['Makanan Berat', 'makanan-berat', 'Nasi rames, masakan rumahan, dan porsi kenyang.'],
            ['Aneka Ayam & Bebek', 'aneka-ayam-bebek', 'Ayam geprek, penyetan, ayam bakar, dan bebek goreng.'],
            ['Mie & Bakso', 'mie-bakso', 'Mie ayam, bakso urat, mie pedas, dan kwetiau.'],
            ['Camilan & Snack', 'camilan-snack', 'Gorengan, roti bakar, dimsum, dan jajanan sore.'],
            ['Minuman & Kopi', 'minuman-kopi', 'Es teh jumbo, aneka jus, boba, dan racikan kopi.'],
        ] as [$nama, $slug, $desk]) {
            $kat[$slug] = Kategori::firstOrCreate(['slug' => $slug], ['nama' => $nama, 'deskripsi' => $desk]);
        }

        if (TempatMakan::exists()) {
            return; // jangan gandakan data saat seeder dijalankan ulang
        }

        $jamStandar = fn (string $b, string $t, array $libur = []) => collect(range(0, 6))
            ->mapWithKeys(fn ($h) => [$h => in_array($h, $libur, true) ? null : [$b, $t]])->all();

        $data = [
            [
                'pemilik' => $slamet, 'status' => 'terbit', 'hari' => 30,
                'nama' => 'Warung Makan Barokah UMS',
                'deskripsi' => "Warung legendaris mahasiswa UMS dengan masakan rumahan, sayur segar, dan prasmanan harga ramah kantong.\nSambal bawangnya juara.",
                'alamat' => 'Jl. Garuda Mas No. 12, Pabelan, Kartasura (500 m utara Kampus 2 UMS)',
                'maps' => 'https://maps.app.goo.gl/UMSBarokah01',
                'telp' => '081234567890',
                'jam' => $jamStandar('07:00', '21:00', [6]),
                'foto' => ['photo-1555396273-367ea4eb4db5', 'photo-1517248135467-4c7edcad34c4'],
                'menu' => [
                    ['Ayam Geprek Sambal Bawang', 13000, 'aneka-ayam-bebek', 'Ayam krispi dengan ulekan cabai rawit dan lalapan.', 'photo-1626082927389-6cd097cdc6ec'],
                    ['Nasi Telur Dadar Krispi', 8000, 'makanan-berat', 'Telur dadar krispi mengembang dengan sambal kecap.', 'photo-1525351484163-7529414344d8'],
                    ['Nasi Rames Sayur Lodeh', 10000, 'makanan-berat', 'Nasi, sayur lodeh, tempe goreng, dan kerupuk.', 'photo-1512058564366-18510be2db19'],
                    ['Tempe Mendoan (3 pcs)', 5000, 'camilan-snack', 'Mendoan hangat dengan sambal kecap.', null],
                    ['Es Teh Manis Jumbo', 3000, 'minuman-kopi', 'Teh melati khas Solo ukuran jumbo.', 'photo-1556679343-c7306c1976bc'],
                    ['Es Jeruk Peras', 5000, 'minuman-kopi', null, null],
                ],
            ],
            [
                'pemilik' => $sri, 'status' => 'terbit', 'hari' => 25,
                'nama' => 'Mie Ayam Bu Sri Gonilan',
                'deskripsi' => 'Mie ayam homemade dengan topping ayam kecap melimpah dan bakso urat kenyal. Porsi besar untuk mahasiswa.',
                'alamat' => 'Jl. Gonilan Raya No. 45, Gonilan, Kartasura, Sukoharjo',
                'maps' => 'https://maps.app.goo.gl/MieAyamBuSri',
                'telp' => '081327654321',
                'jam' => $jamStandar('09:00', '20:00', [4]),
                'foto' => ['photo-1569718212165-3a8278d5f624', 'photo-1552566626-52f8b828add9'],
                'menu' => [
                    ['Mie Ayam Original', 10000, 'mie-bakso', 'Mie kenyal, ayam kecap, sawi, dan pangsit.', 'photo-1569718212165-3a8278d5f624'],
                    ['Mie Ayam Bakso', 14000, 'mie-bakso', 'Mie ayam dengan dua bakso urat.', null],
                    ['Bakso Urat Jumbo', 15000, 'mie-bakso', 'Bakso urat besar dengan kuah kaldu sapi.', null],
                    ['Mie Ayam Ceker', 13000, 'mie-bakso', null, null],
                    ['Pangsit Goreng', 6000, 'camilan-snack', 'Lima pangsit goreng renyah.', 'photo-1563245372-f21724e3856d'],
                    ['Es Teh', 3000, 'minuman-kopi', null, null],
                ],
            ],
            [
                'pemilik' => $dimas, 'status' => 'terbit', 'hari' => 20,
                'nama' => 'Geprek Kampus Mendungan',
                'deskripsi' => 'Spesialis ayam geprek dengan level pedas 0–10 dan nasi sepuasnya untuk menu paket.',
                'alamat' => 'Jl. Mendungan No. 8, Pabelan, Kartasura (dekat gerbang belakang UMS)',
                'maps' => 'https://www.google.com/maps/place/Universitas+Muhammadiyah+Surakarta',
                'telp' => '085600112233',
                'jam' => $jamStandar('10:00', '22:00'),
                'foto' => ['photo-1626645738196-c2a7c87a8f58', 'photo-1598515214211-89d3c73ae83b'],
                'menu' => [
                    ['Paket Geprek + Nasi', 12000, 'aneka-ayam-bebek', 'Ayam geprek, nasi, dan es teh.', 'photo-1626645738196-c2a7c87a8f58'],
                    ['Geprek Mozarella', 18000, 'aneka-ayam-bebek', 'Geprek dengan lelehan keju mozarella.', null],
                    ['Ayam Bakar Madu', 16000, 'aneka-ayam-bebek', null, 'photo-1598515214211-89d3c73ae83b'],
                    ['Nasi Putih', 3000, 'makanan-berat', null, null],
                    ['Kentang Goreng', 8000, 'camilan-snack', null, null],
                    ['Es Lemon Tea', 5000, 'minuman-kopi', null, null],
                ],
            ],
            [
                'pemilik' => $slamet, 'status' => 'terbit', 'hari' => 15,
                'nama' => 'Kopi Senja Pabelan',
                'deskripsi' => 'Kedai kopi tempat nugas dengan wifi kencang, colokan di setiap meja, dan camilan sore.',
                'alamat' => 'Jl. Ahmad Yani No. 157, Pabelan, Kartasura (seberang Kampus 1 UMS)',
                'maps' => 'https://maps.app.goo.gl/KopiSenjaPbl',
                'telp' => null,
                // Buka sampai lewat tengah malam
                'jam' => $jamStandar('15:00', '01:00'),
                'foto' => ['photo-1495474472287-4d71bcdd2085', 'photo-1509042239860-f550ce710b93'],
                'menu' => [
                    ['Es Kopi Susu Gula Aren', 15000, 'minuman-kopi', 'Espresso, susu segar, dan gula aren.', 'photo-1509042239860-f550ce710b93'],
                    ['Americano', 12000, 'minuman-kopi', null, 'photo-1495474472287-4d71bcdd2085'],
                    ['Matcha Latte', 18000, 'minuman-kopi', null, null],
                    ['Roti Bakar Coklat Keju', 12000, 'camilan-snack', null, null],
                    ['Pisang Goreng Madu', 10000, 'camilan-snack', null, null],
                    ['Indomie Telur Kornet', 13000, 'mie-bakso', 'Teman begadang mengerjakan tugas.', null],
                ],
            ],
            [
                'pemilik' => $sri, 'status' => 'terbit', 'hari' => 12,
                'nama' => 'Nasi Goreng Pak Kumis',
                'deskripsi' => 'Nasi goreng, mie goreng, dan magelangan di atas arang. Buka malam hari.',
                'alamat' => 'Jl. Tanjung Anom No. 3, Gonilan, Kartasura',
                'maps' => 'https://maps.app.goo.gl/NasgorPakKumis',
                'telp' => '082133445566',
                'jam' => $jamStandar('17:00', '23:30', [0]),
                'foto' => ['photo-1585032226651-759b368d7246'],
                'menu' => [
                    ['Nasi Goreng Biasa', 12000, 'makanan-berat', null, 'photo-1585032226651-759b368d7246'],
                    ['Nasi Goreng Seafood', 17000, 'makanan-berat', 'Udang, cumi, dan bakso ikan.', null],
                    ['Magelangan', 13000, 'makanan-berat', 'Campuran nasi dan mie goreng.', null],
                    ['Mie Goreng Jawa', 12000, 'mie-bakso', null, null],
                    ['Kwetiau Goreng', 14000, 'mie-bakso', null, null],
                    ['Teh Hangat', 2500, 'minuman-kopi', null, null],
                ],
            ],
            [
                'pemilik' => $dimas, 'status' => 'terbit', 'hari' => 8,
                'nama' => 'Dimsum & Boba Corner',
                'deskripsi' => 'Dimsum kukus aneka isi dan minuman boba brown sugar. Favorit untuk jajan sore.',
                'alamat' => 'Ruko Pabelan Indah Blok B2, Jl. A. Yani, Pabelan, Kartasura',
                'maps' => 'https://maps.app.goo.gl/DimsumBobaCorner',
                'telp' => '085600112233',
                'jam' => $jamStandar('11:00', '21:00'),
                'foto' => ['photo-1606491956689-2ea866880c84', 'photo-1558857563-b371033873b8'],
                'menu' => [
                    ['Dimsum Ayam (4 pcs)', 12000, 'camilan-snack', null, 'photo-1606491956689-2ea866880c84'],
                    ['Dimsum Udang (4 pcs)', 15000, 'camilan-snack', null, null],
                    ['Lumpia Kulit Tahu', 10000, 'camilan-snack', null, null],
                    ['Boba Brown Sugar', 14000, 'minuman-kopi', null, 'photo-1558857563-b371033873b8'],
                    ['Thai Tea', 10000, 'minuman-kopi', null, 'photo-1541518763669-27fef04b14ea'],
                ],
            ],
            [
                // Data awal buatan admin, belum memiliki pemilik (FR-12.2)
                'pemilik' => null, 'status' => 'terbit', 'hari' => 40,
                'nama' => 'Soto Seger Mbok Giyem',
                'deskripsi' => 'Soto ayam kampung kuah bening khas Solo dengan aneka sate dan gorengan.',
                'alamat' => 'Jl. Slamet Riyadi No. 520, Kartasura (200 m dari Masjid UMS)',
                'maps' => 'https://www.google.com/maps/place/Soto+Segeer+Mbok+Giyem+Kartasura/@-7.554973,110.6715488,13z/data=!4m10!1m2!2m1!1sSoto+Seger+Mbok+Giyem+Jl.+Slamet+Riyadi+No.+520,+Kartasura+(200+m+dari+Masjid+UMS)!3m6!1s0x2e7a156e7957651b:0xdddb348250958bab!8m2!3d-7.5549631!4d110.747798!15sClJTb3RvIFNlZ2VyIE1ib2sgR2l5ZW0gSmwuIFNsYW1ldCBSaXlhZGkgTm8uIDUyMCwgS2FydGFzdXJhICgyMDAgbSBkYXJpIE1hc2ppZCBVTVMpWk8iTXNvdG8gc2VnZXIgbWJvayBnaXllbSBqbCBzbGFtZXQgcml5YWRpIG5vIDUyMCBrYXJ0YXN1cmEgMjAwIG0gZGFyaSBtYXNqaWQgdW1zkgEPc290b19yZXN0YXVyYW50mgEkQ2hkRFNVaE5NRzluUzBWSlEwRm5TVU5DTW05eGJHeEJSUkFC4AEA-gEECAAQRQ!16s%2Fg%2F11fk7g9l78?entry=ttu&g_ep=EgoyMDI2MTEyMy4wIKXMDSoASAFQAw%3D%3D',
                'telp' => null,
                'jam' => $jamStandar('06:00', '13:00'),
                'foto' => ['photo-1547592166-23ac45744acd'],
                'menu' => [
                    ['Soto Ayam Kampung', 9000, 'makanan-berat', 'Kuah bening, suwiran ayam kampung.', 'photo-1547592166-23ac45744acd'],
                    ['Soto Daging Sapi', 13000, 'makanan-berat', null, null],
                    ['Sate Telur Puyuh', 3000, 'camilan-snack', null, null],
                    ['Sate Usus', 2000, 'camilan-snack', null, null],
                    ['Perkedel Kentang', 2000, 'camilan-snack', null, null],
                    ['Es Teh Tawar', 2000, 'minuman-kopi', null, null],
                ],
            ],
            [
                'pemilik' => $slamet, 'status' => 'terbit', 'hari' => 3,
                'nama' => 'Penyetan Mas Bro',
                'deskripsi' => 'Lele, ayam, dan tahu tempe penyet dengan sambal terasi pedas nampol.',
                'alamat' => 'Jl. Kartasura–Pabelan No. 21, Kartasura',
                'maps' => 'https://maps.app.goo.gl/PenyetanMasBro',
                'telp' => '081234567890',
                'jam' => $jamStandar('10:00', '22:00', [5]),
                'foto' => ['photo-1562967914-608f82629710'],
                'menu' => [
                    ['Lele Penyet', 11000, 'aneka-ayam-bebek', null, null],
                    ['Ayam Penyet', 14000, 'aneka-ayam-bebek', null, 'photo-1562967914-608f82629710'],
                    ['Bebek Goreng', 22000, 'aneka-ayam-bebek', 'Bebek goreng empuk dengan sambal korek.', null],
                    ['Tahu Tempe Penyet', 8000, 'makanan-berat', null, null],
                    ['Es Teh Jumbo', 3000, 'minuman-kopi', null, null],
                ],
            ],
            [
                'pemilik' => $dimas, 'status' => 'menunggu', 'hari' => null,
                'nama' => 'Salad Bowl Sehat',
                'deskripsi' => 'Salad bowl dan rice bowl sehat untuk mahasiswa yang sedang diet.',
                'alamat' => 'Jl. Gonilan Gg. Melati No. 2, Gonilan, Kartasura',
                'maps' => 'https://maps.app.goo.gl/SaladBowlSehat',
                'telp' => null,
                'jam' => $jamStandar('08:00', '17:00', [6]),
                'foto' => ['photo-1546069901-ba9599a7e63c'],
                'menu' => [
                    ['Chicken Salad Bowl', 22000, 'makanan-berat', null, 'photo-1546069901-ba9599a7e63c'],
                    ['Rice Bowl Teriyaki', 18000, 'makanan-berat', null, null],
                    ['Infused Water', 6000, 'minuman-kopi', null, null],
                ],
            ],
            [
                'pemilik' => $sri, 'status' => 'ditolak', 'hari' => null,
                'nama' => 'Angkringan Lik Man',
                'deskripsi' => null,
                'alamat' => 'Pabelan',
                'maps' => 'https://maps.app.goo.gl/AngkringanLikMan',
                'telp' => null,
                'jam' => $jamStandar('18:00', '02:00'),
                'foto' => ['photo-1504674900247-0877df9cc836'],
                'menu' => [
                    ['Nasi Kucing', 3000, 'makanan-berat', null, null],
                    ['Wedang Jahe', 4000, 'minuman-kopi', null, null],
                ],
            ],
            [
                'pemilik' => null, 'status' => 'draft', 'hari' => null,
                'nama' => 'Bakmi Jowo Pak Gareng',
                'deskripsi' => 'Data awal, sedang dilengkapi admin.',
                'alamat' => 'Jl. Pabelan Raya, Kartasura',
                'maps' => null,
                'telp' => null,
                'jam' => [],
                'foto' => [],
                'menu' => [],
            ],
        ];

        // Titik pin contoh (perkiraan) di sekitar UMS; Soto Seger memakai titik dari tautan Maps.
        $koordinat = [
            'Warung Makan Barokah UMS' => [-7.5470000, 110.7480000],
            'Mie Ayam Bu Sri Gonilan' => [-7.5560000, 110.7390000],
            'Geprek Kampus Mendungan' => [-7.5495000, 110.7535000],
            'Kopi Senja Pabelan' => [-7.5532000, 110.7455000],
            'Nasi Goreng Pak Kumis' => [-7.5585000, 110.7420000],
            'Dimsum & Boba Corner' => [-7.5525000, 110.7500000],
            'Soto Seger Mbok Giyem' => [-7.5549631, 110.7477980],
            'Penyetan Mas Bro' => [-7.5600000, 110.7510000],
            'Salad Bowl Sehat' => [-7.5565000, 110.7405000],
            'Angkringan Lik Man' => [-7.5480000, 110.7440000],
        ];

        foreach ($data as $d) {
            $tempat = TempatMakan::create([
                'user_id' => $d['pemilik']?->id,
                'nama' => $d['nama'],
                'deskripsi' => $d['deskripsi'],
                'alamat' => $d['alamat'],
                'google_maps_url' => $d['maps'],
                'latitude' => $koordinat[$d['nama']][0] ?? null,
                'longitude' => $koordinat[$d['nama']][1] ?? null,
                'no_telp' => $d['telp'],
                'status' => $d['status'],
                'diterbitkan_pada' => $d['hari'] ? now()->subDays($d['hari']) : null,
            ]);

            foreach ($d['jam'] as $hari => $jam) {
                $tempat->jamBuka()->where('hari', $hari)->update([
                    'jam_buka' => $jam[0] ?? null,
                    'jam_tutup' => $jam[1] ?? null,
                    'tutup_seharian' => $jam === null,
                ]);
            }

            foreach ($d['foto'] as $i => $id) {
                $tempat->fotoTempat()->create(['path' => self::U.$id.'?auto=format&fit=crop&w=1200&q=75', 'jenis' => 'tempat', 'urutan' => $i]);
            }

            foreach ($d['menu'] as [$nama, $harga, $k, $desk, $foto]) {
                $tempat->menu()->create([
                    'nama_menu' => $nama,
                    'harga' => $harga,
                    'kategori_id' => $kat[$k]->id,
                    'deskripsi' => $desk,
                    'foto' => $foto ? self::U.$foto.'?auto=format&fit=crop&w=400&q=75' : null,
                    'is_tersedia' => true,
                ]);
            }

            if ($d['hari']) {
                $tempat->update(['menu_diperbarui_pada' => now()->subDays(max(1, intdiv($d['hari'], 3)))]);
            }

            // Riwayat pengajuan
            if ($d['pemilik'] && $d['status'] === 'terbit') {
                Pengajuan::forceCreate([
                    'tempat_makan_id' => $tempat->id, 'user_id' => $d['pemilik']->id, 'status' => 'disetujui',
                    'diperiksa_oleh' => $admin->id, 'diperiksa_pada' => now()->subDays($d['hari']),
                    'created_at' => now()->subDays($d['hari'] + 1),
                ]);
            } elseif ($d['status'] === 'menunggu') {
                Pengajuan::forceCreate([
                    'tempat_makan_id' => $tempat->id, 'user_id' => $d['pemilik']->id, 'status' => 'menunggu',
                    'created_at' => now()->subHours(20),
                ]);
            } elseif ($d['status'] === 'ditolak') {
                Pengajuan::forceCreate([
                    'tempat_makan_id' => $tempat->id, 'user_id' => $d['pemilik']->id, 'status' => 'ditolak',
                    'alasan_penolakan' => 'Alamat terlalu singkat dan belum ada patokan. Mohon tambahkan nama jalan dan deskripsi tempat.',
                    'diperiksa_oleh' => $admin->id, 'diperiksa_pada' => now()->subDay(),
                    'created_at' => now()->subDays(2),
                ]);
            }
        }

        // 3. Rating contoh
        $menuTerbit = Menu::whereHas('tempatMakan', fn ($q) => $q->terbit())->get();
        foreach ($menuTerbit as $i => $menu) {
            if ($i % 2 === 0) {
                Rating::create(['user_id' => $customer->id, 'menu_id' => $menu->id, 'rating' => [5, 4, 5, 3, 4][$i % 5]]);
            }
            if ($i % 3 === 0) {
                Rating::create(['user_id' => $rina->id, 'menu_id' => $menu->id, 'rating' => [4, 5, 4][$i % 3]]);
            }
        }
    }
}
