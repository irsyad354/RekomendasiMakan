<?php

namespace Tests\Feature;

use App\Models\TempatMakan;
use App\Models\User;
use App\Support\Kampus;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_jarak_dari_kampus(): void
    {
        $this->assertEqualsWithDelta(0, Kampus::jarakKm(Kampus::LATITUDE, Kampus::LONGITUDE), 0.001);
        // 0,01 derajat lintang ≈ 1,11 km
        $this->assertEqualsWithDelta(1.11, Kampus::jarakKm(Kampus::LATITUDE + 0.01, Kampus::LONGITUDE), 0.02);
        $this->assertSame('450 m', jarak_label(0.452));
        $this->assertSame('1,2 km', jarak_label(1.24));
    }

    public function test_halaman_peta_memuat_kampus_dan_tempat_terbit_saja(): void
    {
        $res = $this->get('/peta')->assertOk()->assertSee('Peta kuliner sekitar UMS')->assertSee('data-peta', false);

        $res->assertSee('-7.551314303484081', false)->assertSee('110.7472514662866', false);
        $res->assertSee('Soto Seger Mbok Giyem')->assertSee('Penyetan Mas Bro');
        $res->assertDontSee('Salad Bowl Sehat')->assertDontSee('Angkringan Lik Man');
    }

    public function test_peta_fokus_ke_tempat_dan_abaikan_slug_tidak_valid(): void
    {
        $this->get('/peta?tempat=soto-seger-mbok-giyem')->assertOk()->assertSee('&quot;fokus&quot;:&quot;soto-seger-mbok-giyem&quot;', false);
        $this->get('/peta?tempat=tidak-ada')->assertOk()->assertSee('&quot;fokus&quot;:null', false);
    }

    public function test_tempat_tanpa_koordinat_tidak_muncul_di_peta(): void
    {
        $this->get('/peta')->assertSee('&quot;slug&quot;:&quot;soto-seger-mbok-giyem&quot;', false);

        TempatMakan::where('slug', 'soto-seger-mbok-giyem')->update(['latitude' => null, 'longitude' => null]);

        $this->get('/peta')->assertDontSee('&quot;slug&quot;:&quot;soto-seger-mbok-giyem&quot;', false)->assertSee('belum punya titik peta');
        // Tombol Google Maps tetap jadi aksi utama
        $this->get('/tempat/soto-seger-mbok-giyem')->assertOk()->assertDontSee('Buka di Peta JajanYuk')->assertSee('Buka di Google Maps');
    }

    public function test_detail_punya_peta_mini_dan_tautan_ke_peta(): void
    {
        $this->get('/tempat/mie-ayam-bu-sri-gonilan')
            ->assertOk()
            ->assertSee('data-peta', false)
            ->assertSee('Buka di Peta JajanYuk')
            ->assertSee('Buka di Google Maps')
            ->assertSee(route('peta', ['tempat' => 'mie-ayam-bu-sri-gonilan']), false)
            ->assertSee('dari kampus UMS');
    }

    public function test_simpan_koordinat_dan_validasi(): void
    {
        $slamet = User::where('email', 'slamet@jajanyuk.test')->first();
        $tempat = $slamet->tempatMakan()->where('status', 'terbit')->first();
        $this->actingAs($slamet);

        $base = ['nama' => $tempat->nama, 'alamat' => $tempat->alamat, 'google_maps_url' => 'https://maps.app.goo.gl/abc'];
        $jam = $tempat->jamBuka->mapWithKeys(fn ($j) => [$j->hari => $j->tutup_seharian
            ? ['tutup_seharian' => '1']
            : ['buka' => substr($j->jam_buka, 0, 5), 'tutup' => substr($j->jam_tutup, 0, 5), 'tutup_seharian' => '0']])->all();

        $this->put(route('kelola.tempat.update', $tempat), $base + ['jam' => $jam, 'latitude' => '95', 'longitude' => '110.7'])
            ->assertSessionHasErrors('latitude');
        $this->put(route('kelola.tempat.update', $tempat), $base + ['jam' => $jam, 'latitude' => '-7.55'])
            ->assertSessionHasErrors('longitude');
        $this->put(route('kelola.tempat.update', $tempat), $base + ['jam' => $jam, 'latitude' => 'abc', 'longitude' => '110.7'])
            ->assertSessionHasErrors('latitude');

        $this->put(route('kelola.tempat.update', $tempat), $base + ['jam' => $jam, 'latitude' => '-7.5521', 'longitude' => '110.7488'])
            ->assertSessionHasNoErrors();
        $tempat->refresh();
        $this->assertEqualsWithDelta(-7.5521, $tempat->latitude, 0.00001);
        $this->assertEqualsWithDelta(110.7488, $tempat->longitude, 0.00001);

        $this->get(route('kelola.tempat.edit', $tempat))->assertOk()->assertSee('Titik lokasi di peta');
    }
}
