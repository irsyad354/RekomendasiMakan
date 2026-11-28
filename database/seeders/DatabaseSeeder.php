<?php

namespace Database\Seeders;

use App\Models\FotoTempat;
use App\Models\JamBuka;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Rating;
use App\Models\TempatMakan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed initial application foundation data.
     */
    public function run(): void
    {
        // 1. Akun Awal (Admin, Pemilik Toko, Customer)
        $admin = User::firstOrCreate(
            ['email' => 'admin@jajanyuk.test'],
            [
                'name' => 'Administrator JajanYuk',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'no_telp' => '081200000001',
            ]
        );

        $pemilik = User::firstOrCreate(
            ['email' => 'slamet@jajanyuk.test'],
            [
                'name' => 'Pak Slamet (Pemilik Warung)',
                'password' => Hash::make('password'),
                'role' => 'pemilik_toko',
                'no_telp' => '081234567890',
            ]
        );

        $customer = User::firstOrCreate(
            ['email' => 'mahasiswa@jajanyuk.test'],
            [
                'name' => 'Budi Santoso (Mahasiswa UMS)',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'no_telp' => '085712345678',
            ]
        );

        // 2. Kategori Makanan Awal
        $kategoriList = [
            [
                'nama' => 'Makanan Berat',
                'slug' => 'makanan-berat',
                'deskripsi' => 'Nasi rames, masakan rumahan, dan porsi kenyang.',
                'icon' => 'utensils',
            ],
            [
                'nama' => 'Aneka Ayam & Bebek',
                'slug' => 'aneka-ayam-bebek',
                'deskripsi' => 'Ayam geprek, penyetan, ayam bakar, dan bebek goreng.',
                'icon' => 'drumstick',
            ],
            [
                'nama' => 'Mie & Bakso',
                'slug' => 'mie-bakso',
                'deskripsi' => 'Mie ayam, bakso urat, mie pedas, dan kwetiau.',
                'icon' => 'bowl',
            ],
            [
                'nama' => 'Camilan & Snack',
                'slug' => 'camilan-snack',
                'deskripsi' => 'Gorengan, roti bakar, dimsum, dan jajanan sore.',
                'icon' => 'cookie',
            ],
            [
                'nama' => 'Minuman & Kopi',
                'slug' => 'minuman-kopi',
                'deskripsi' => 'Es teh jumbo, aneka jus, boba, dan racikan kopi.',
                'icon' => 'coffee',
            ],
        ];

        $kategoriModels = [];
        foreach ($kategoriList as $kat) {
            $kategoriModels[$kat['slug']] = Kategori::firstOrCreate(
                ['slug' => $kat['slug']],
                $kat
            );
        }

        // 3. Sampel Tempat Makan Sekitar UMS
        $tempatMakan = TempatMakan::firstOrCreate(
            ['slug' => 'warung-makan-barokah-ums'],
            [
                'user_id' => $pemilik->id,
                'nama' => 'Warung Makan Barokah UMS',
                'deskripsi' => 'Tempat makan legendaris mahasiswa UMS menyajikan aneka masakan rumahan, sayur segar, ayam geprek, dan nasi prasmanan dengan harga ramah kantong.',
                'alamat' => 'Jl. Garuda Mas No. 12, Pabelan, Kartasura (500m utara Kampus 2 UMS)',
                'google_maps_url' => 'https://maps.google.com/?q=Universitas+Muhammadiyah+Surakarta',
                'status_publikasi' => 'terbit',
            ]
        );

        // Foto Tempat
        FotoTempat::firstOrCreate(
            ['tempat_makan_id' => $tempatMakan->id, 'foto_path' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=800&q=80'],
            ['caption' => 'Suasana depan warung makan', 'is_utama' => true]
        );

        // Jam Buka
        $hariHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        foreach ($hariHari as $hari) {
            JamBuka::firstOrCreate(
                ['tempat_makan_id' => $tempatMakan->id, 'hari' => $hari],
                [
                    'jam_buka' => $hari === 'Minggu' ? null : '08:00:00',
                    'jam_tutup' => $hari === 'Minggu' ? null : '21:00:00',
                    'is_libur' => $hari === 'Minggu',
                ]
            );
        }

        // Menu Makanan
        $menu1 = Menu::firstOrCreate(
            ['tempat_makan_id' => $tempatMakan->id, 'nama_menu' => 'Ayam Geprek Sambal Bawang'],
            [
                'kategori_id' => $kategoriModels['aneka-ayam-bebek']->id,
                'harga' => 13000,
                'deskripsi' => 'Ayam krispi gurih dengan ulekan cabai rawit pedas mantap plus lalapan segar.',
                'foto' => 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?auto=format&fit=crop&w=400&q=80',
                'is_tersedia' => true,
            ]
        );

        $menu2 = Menu::firstOrCreate(
            ['tempat_makan_id' => $tempatMakan->id, 'nama_menu' => 'Nasi Telur Dadar Krispi'],
            [
                'kategori_id' => $kategoriModels['makanan-berat']->id,
                'harga' => 8000,
                'deskripsi' => 'Telur dadar goreng krispi mengembang disiram sambal kecap manis pedas.',
                'foto' => 'https://images.unsplash.com/photo-1525351484163-7529414344d8?auto=format&fit=crop&w=400&q=80',
                'is_tersedia' => true,
            ]
        );

        $menu3 = Menu::firstOrCreate(
            ['tempat_makan_id' => $tempatMakan->id, 'nama_menu' => 'Es Teh Manis Jumbo Kampus'],
            [
                'kategori_id' => $kategoriModels['minuman-kopi']->id,
                'harga' => 3000,
                'deskripsi' => 'Teh melati wangi khas Solo dengan ukuran jumbo yang segar menyegarkan.',
                'foto' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=400&q=80',
                'is_tersedia' => true,
            ]
        );

        // Rating Customer untuk Menu
        Rating::updateOrCreate(
            ['user_id' => $customer->id, 'menu_id' => $menu1->id],
            ['rating' => 5]
        );

        Rating::updateOrCreate(
            ['user_id' => $customer->id, 'menu_id' => $menu2->id],
            ['rating' => 4]
        );
    }
}
