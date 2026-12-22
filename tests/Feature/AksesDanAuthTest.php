<?php

namespace Tests\Feature;

use App\Models\Pengajuan;
use App\Models\TempatMakan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesDanAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function test_registrasi_pemilik_dan_email_unik(): void
    {
        $this->post('/auth/pemilik/register', [
            'name' => 'Bu Tini', 'email' => 'tini@contoh.id', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('pemilik.dashboard'));
        $this->assertAuthenticated();
        $this->assertSame('pemilik_toko', User::where('email', 'tini@contoh.id')->value('role'));

        auth()->logout();
        $this->post('/auth/pemilik/register', [
            'name' => 'Lain', 'email' => 'tini@contoh.id', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('email');
        $this->assertSame(1, User::where('email', 'tini@contoh.id')->count());
    }

    public function test_login_salah_pesan_umum_dan_dibatasi(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/auth/admin/login', ['email' => 'admin@jajanyuk.test', 'password' => 'salah'])
                ->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);
        }
        $this->post('/auth/admin/login', ['email' => 'admin@jajanyuk.test', 'password' => 'password'])->assertStatus(429);
    }

    public function test_login_sesuai_peran(): void
    {
        // Akun pemilik tidak bisa masuk lewat login admin
        $this->post('/auth/admin/login', ['email' => 'slamet@jajanyuk.test', 'password' => 'password'])->assertSessionHasErrors('email');
        $this->post('/auth/pemilik/login', ['email' => 'slamet@jajanyuk.test', 'password' => 'password'])->assertRedirect(route('pemilik.dashboard'));
    }

    public function test_akses_admin_ditolak_untuk_tamu_dan_pemilik(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('auth.admin.login'));
        $this->actingAs($this->user('slamet@jajanyuk.test'))->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($this->user('mahasiswa@jajanyuk.test'))->get('/admin/pengajuan')->assertForbidden();
    }

    public function test_pemilik_tidak_bisa_membuka_tempat_pemilik_lain(): void
    {
        $milikSri = TempatMakan::where('user_id', $this->user('sri@jajanyuk.test')->id)->first();
        $slamet = $this->user('slamet@jajanyuk.test');

        $this->actingAs($slamet)->get(route('kelola.tempat.edit', $milikSri))->assertForbidden();
        $this->actingAs($slamet)->put(route('kelola.tempat.update', $milikSri), ['nama' => 'Dibajak'])->assertRedirect();
        $this->assertNotSame('Dibajak', $milikSri->fresh()->nama);
    }

    public function test_semua_halaman_panel_dapat_dibuka(): void
    {
        $admin = $this->user('admin@jajanyuk.test');
        foreach (['/admin/dashboard', '/admin/pengajuan', '/admin/pengajuan?tab=riwayat', '/admin/tempat', '/admin/tempat?status=tanpa-pemilik',
            '/admin/kategori', '/admin/pengguna', '/admin/pengguna?peran=customer', '/admin/rating', '/kelola/tempat/baru'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
        foreach (TempatMakan::all() as $t) {
            $this->actingAs($admin)->get(route('kelola.tempat.edit', $t))->assertOk();
        }
        $this->actingAs($admin)->get(route('admin.pengajuan.show', Pengajuan::first()))->assertOk();

        $pemilik = $this->user('slamet@jajanyuk.test');
        $this->actingAs($pemilik)->get('/pemilik/dashboard')->assertOk()->assertSee('Warung Makan Barokah UMS');
        $tempat = $pemilik->tempatMakan()->first();
        $this->actingAs($pemilik)->get(route('kelola.menu.create', $tempat))->assertOk();
        $this->actingAs($pemilik)->get(route('kelola.menu.edit', [$tempat, $tempat->menu()->first()]))->assertOk();

        $this->actingAs($this->user('mahasiswa@jajanyuk.test'))->get('/customer/dashboard')->assertOk();
    }
}
