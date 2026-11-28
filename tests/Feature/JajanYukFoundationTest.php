<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JajanYukFoundationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Halaman beranda dapat diakses publik tanpa login.
     */
    public function test_halaman_beranda_dapat_diakses_publik(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('JajanYuk');
        $response->assertSee('Temukan Makanan Favoritmu, Yuk!');
        $response->assertSee('Warung Makan Barokah UMS');
        $response->assertSee('Login');
    }

    /**
     * Halaman detail tempat makan dapat diakses publik.
     */
    public function test_detail_tempat_makan_dapat_diakses_publik(): void
    {
        $response = $this->get('/tempat-makan/warung-makan-barokah-ums');

        $response->assertStatus(200);
        $response->assertSee('Warung Makan Barokah UMS');
        $response->assertSee('Ayam Geprek Sambal Bawang');
        $response->assertSee('Jam Operasional');
    }

    /**
     * Halaman pemilih peran login dapat diakses.
     */
    public function test_halaman_pilihan_peran_login_dapat_diakses(): void
    {
        $response = $this->get('/auth/pilih-peran');

        $response->assertStatus(200);
        $response->assertSee('Customer');
        $response->assertSee('Pemilik Toko');
        $response->assertSee('Administrator');
    }

    /**
     * Halaman form login tiap peran dapat diakses.
     */
    public function test_halaman_login_setiap_peran_dapat_diakses(): void
    {
        $this->get('/auth/customer/login')->assertStatus(200)->assertSee('Login Customer');
        $this->get('/auth/pemilik/login')->assertStatus(200)->assertSee('Login Pemilik Toko');
        $this->get('/auth/admin/login')->assertStatus(200)->assertSee('Login Administrator');
    }

    /**
     * Pengguna tanpa autentikasi dialihkan saat mengakses dashboard ber-middleware.
     */
    public function test_dashboard_terlindungi_middleware(): void
    {
        $this->get('/customer/dashboard')->assertRedirect(route('login'));
        $this->get('/pemilik/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
    }

    /**
     * Customer dapat mengakses customer dashboard setelah login.
     */
    public function test_customer_dapat_mengakses_dashboard_customer(): void
    {
        $customer = User::where('role', 'customer')->first();

        $response = $this->actingAs($customer)->get('/customer/dashboard');

        $response->assertStatus(200);
        $response->assertSee($customer->name);
        $response->assertSee('Riwayat Rating Menu Saya');
    }

    /**
     * Pemilik toko dapat mengakses pemilik dashboard setelah login.
     */
    public function test_pemilik_toko_dapat_mengakses_dashboard_pemilik(): void
    {
        $pemilik = User::where('role', 'pemilik_toko')->first();

        $response = $this->actingAs($pemilik)->get('/pemilik/dashboard');

        $response->assertStatus(200);
        $response->assertSee($pemilik->name);
        $response->assertSee('Daftar Tempat Makan Milik Anda');
    }

    /**
     * Admin dapat mengakses admin dashboard setelah login.
     */
    public function test_admin_dapat_mengakses_dashboard_admin(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Super Administrator');
        $response->assertSee('Statistik Overview');
    }
}
