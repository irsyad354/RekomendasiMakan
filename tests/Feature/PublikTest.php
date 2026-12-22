<?php

namespace Tests\Feature;

use App\Models\TempatMakan;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublikTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_beranda_hanya_menampilkan_tempat_terbit(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Temukan Makanan Favoritmu')
            ->assertSee('Mie Ayam Bu Sri Gonilan')
            ->assertDontSee('Salad Bowl Sehat')
            ->assertDontSee('Angkringan Lik Man');
    }

    public function test_pencarian_nama_menu_dan_nama_tempat(): void
    {
        $this->get('/?q=dimsum')->assertSee('Dimsum &amp; Boba Corner', false)->assertDontSee('Mie Ayam Bu Sri Gonilan');
        // nama menu, tidak peka huruf besar/kecil
        $this->get('/?q=GEPREK')->assertSee('Geprek Kampus Mendungan')->assertSee('Warung Makan Barokah UMS');
    }

    public function test_filter_harga_per_menu_dan_kategori(): void
    {
        // Hanya tempat dengan minimal satu menu Mie & Bakso <= 10.000
        $res = $this->get('/?kategori[]=mie-bakso&max=10000')->assertOk();
        $res->assertSee('Mie Ayam Bu Sri Gonilan');
        $res->assertDontSee('Nasi Goreng Pak Kumis'); // mie termurahnya 12.000
        $res->assertDontSee('Geprek Kampus Mendungan');
    }

    public function test_validasi_min_lebih_besar_dari_max(): void
    {
        $this->get('/?min=20000&max=1000')
            ->assertOk()
            ->assertSee('Harga maksimum harus lebih besar')
            ->assertSee('Nasi Goreng Pak Kumis'); // filter tidak dijalankan
    }

    public function test_tidak_ada_hasil_menampilkan_reset(): void
    {
        $this->get('/?q=zzzzzz')->assertSee('Tidak ada hasil')->assertSee('Reset pencarian');
    }

    public function test_detail_tempat_dan_fallback_maps(): void
    {
        $this->get('/tempat/mie-ayam-bu-sri-gonilan')
            ->assertOk()
            ->assertSee('Rp 10.000')
            ->assertSee('Buka di Google Maps')
            ->assertSee('Menu diperbarui');

        // Tautan pin dari pemilik/admin dipakai apa adanya
        $this->get('/tempat/soto-seger-mbok-giyem')
            ->assertSee('https://www.google.com/maps/place/Soto+Segeer+Mbok+Giyem+Kartasura', false);

        // Tanpa tautan: pakai pencarian Maps dari nama + alamat
        TempatMakan::where('slug', 'soto-seger-mbok-giyem')->update(['google_maps_url' => null]);
        $this->get('/tempat/soto-seger-mbok-giyem')
            ->assertSee('https://www.google.com/maps/search/?api=1&amp;query=Soto', false);
    }

    public function test_detail_menandai_menu_cocok_filter(): void
    {
        $this->get('/tempat/mie-ayam-bu-sri-gonilan?max=10000&kategori[]=mie-bakso')->assertSee('menu cocok dengan filter');
    }

    public function test_tempat_belum_terbit_404(): void
    {
        foreach (TempatMakan::where('status', '!=', 'terbit')->get() as $t) {
            $this->get('/tempat/'.$t->slug)->assertNotFound();
        }
    }
}
