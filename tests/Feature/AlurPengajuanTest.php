<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Pengajuan;
use App\Models\Rating;
use App\Models\TempatMakan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AlurPengajuanTest extends TestCase
{
    use RefreshDatabase;

    private User $pemilik;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');
        $this->pemilik = User::where('email', 'sri@jajanyuk.test')->first();
        $this->admin = User::where('email', 'admin@jajanyuk.test')->first();
    }

    private function jamLengkap(): array
    {
        return collect(range(0, 6))->map(fn ($h) => $h === 6
            ? ['tutup_seharian' => '1']
            : ['buka' => '08:00', 'tutup' => '20:00', 'tutup_seharian' => '0'])->all();
    }

    public function test_alur_lengkap_draf_tolak_ajukan_ulang_setujui(): void
    {
        // 1. Draf boleh belum lengkap
        $this->actingAs($this->pemilik)->post(route('kelola.tempat.store'), ['nama' => 'Warung Uji'])->assertRedirect();
        $tempat = TempatMakan::where('nama', 'Warung Uji')->firstOrFail();
        $this->assertSame('draft', $tempat->status);
        $this->assertCount(7, $tempat->jamBuka);

        // 2. Belum lengkap => tidak bisa diajukan
        $this->post(route('pemilik.pengajuan.ajukan', $tempat))->assertSessionHas('error');
        $this->assertSame('draft', $tempat->fresh()->status);

        // 3. Tautan non-Google Maps ditolak
        $this->put(route('kelola.tempat.update', $tempat), [
            'nama' => 'Warung Uji', 'alamat' => 'Jl. Uji 1', 'google_maps_url' => 'https://example.com/peta', 'jam' => $this->jamLengkap(),
        ])->assertSessionHasErrors('google_maps_url');

        // 4. Lengkapi data, foto, menu
        $this->put(route('kelola.tempat.update', $tempat), [
            'nama' => 'Warung Uji', 'alamat' => 'Jl. Uji 1, Pabelan', 'google_maps_url' => 'https://maps.app.goo.gl/abc123', 'jam' => $this->jamLengkap(),
        ])->assertSessionHasNoErrors();

        $this->post(route('kelola.foto.store', $tempat), [
            'jenis' => 'tempat',
            'foto' => [UploadedFile::fake()->image('depan.jpg'), UploadedFile::fake()->create('besar.png', 3000, 'image/png'), UploadedFile::fake()->create('dok.pdf', 10, 'application/pdf')],
        ], ['Accept' => 'application/json'])->assertOk()->assertJson(['disimpan' => 1])->assertJsonCount(2, 'galat');

        $this->post(route('kelola.menu.store', $tempat), ['nama_menu' => 'Nasi Uji', 'harga' => '12000.5', 'kategori_id' => Kategori::first()->id])
            ->assertSessionHasErrors('harga');
        $this->post(route('kelola.menu.store', $tempat), ['nama_menu' => 'Nasi Uji', 'harga' => '0', 'kategori_id' => Kategori::first()->id])
            ->assertSessionHasErrors('harga');
        $this->post(route('kelola.menu.store', $tempat), ['nama_menu' => 'Nasi Uji', 'harga' => '12000', 'kategori_id' => Kategori::first()->id, 'is_tersedia' => '1'])
            ->assertSessionHasNoErrors();

        $this->assertSame([], $tempat->fresh()->kekurangan());

        // 5. Ajukan => Menunggu, data terkunci
        $this->post(route('pemilik.pengajuan.ajukan', $tempat))->assertSessionHas('success');
        $this->assertSame('menunggu', $tempat->fresh()->status);
        $this->put(route('kelola.tempat.update', $tempat), ['nama' => 'Ganti'])->assertSessionHas('error');
        $this->assertSame('Warung Uji', $tempat->fresh()->nama);

        // 6. Admin tolak: alasan wajib minimal 10 karakter
        $p = Pengajuan::where('tempat_makan_id', $tempat->id)->latest('id')->first();
        $this->actingAs($this->admin)->post(route('admin.pengajuan.tolak', $p), ['alasan_penolakan' => 'jelek'])->assertSessionHasErrors('alasan_penolakan');
        $this->post(route('admin.pengajuan.tolak', $p), ['alasan_penolakan' => 'Foto kurang jelas, mohon ganti.'])->assertRedirect();
        $this->assertSame('ditolak', $tempat->fresh()->status);

        // Keputusan kedua ditolak: "sudah diproses"
        $this->post(route('admin.pengajuan.setujui', $p))->assertSessionHas('warning', 'Pengajuan ini sudah diproses sebelumnya.');
        $this->assertSame('ditolak', $tempat->fresh()->status);

        // 7. Pemilik melihat alasan, ajukan ulang
        $this->actingAs($this->pemilik)->get(route('kelola.tempat.edit', $tempat))->assertSee('Foto kurang jelas');
        $this->post(route('pemilik.pengajuan.ajukan', $tempat))->assertSessionHas('success');

        // 8. Admin setujui => Terbit dan tampil publik
        $p2 = Pengajuan::where('tempat_makan_id', $tempat->id)->latest('id')->first();
        $this->assertNotSame($p->id, $p2->id);
        $this->actingAs($this->admin)->post(route('admin.pengajuan.setujui', $p2))->assertRedirect();
        $this->assertSame('terbit', $tempat->fresh()->status);
        $this->assertSame(2, Pengajuan::where('tempat_makan_id', $tempat->id)->count());
        $this->get('/tempat/'.$tempat->slug)->assertOk()->assertSee('Nasi Uji');

        // 9. Menu terakhir dari tempat Terbit tidak bisa dihapus
        $menu = $tempat->menu()->first();
        $this->actingAs($this->pemilik)->delete(route('kelola.menu.destroy', [$tempat, $menu]))->assertSessionHas('error');
        $this->assertModelExists($menu);

        // 10. Ubah harga setelah terbit langsung tayang
        $this->put(route('kelola.menu.update', [$tempat, $menu]), ['nama_menu' => 'Nasi Uji', 'harga' => '15000', 'kategori_id' => $menu->kategori_id, 'is_tersedia' => '1'])
            ->assertSessionHasNoErrors();
        $this->get('/tempat/'.$tempat->slug)->assertSee('Rp 15.000');
    }

    public function test_tarik_pengajuan_kembali_ke_draf(): void
    {
        $dimas = User::where('email', 'dimas@jajanyuk.test')->first();
        $tempat = TempatMakan::where('status', 'menunggu')->first();

        $this->actingAs($dimas)->post(route('pemilik.pengajuan.tarik', $tempat))->assertSessionHas('success');
        $this->assertSame('draft', $tempat->fresh()->status);
        $this->assertSame('ditarik', $tempat->pengajuan()->first()->status);
    }

    public function test_admin_input_tanpa_pemilik_terbitkan_sembunyikan_hapus(): void
    {
        $this->actingAs($this->admin)->post(route('kelola.tempat.store'), ['nama' => 'Data Awal Admin', 'pemilik_id' => ''])->assertRedirect();
        $tempat = TempatMakan::where('nama', 'Data Awal Admin')->first();
        $this->assertNull($tempat->user_id);

        // Belum lengkap => tidak bisa terbit
        $this->post(route('admin.tempat.terbitkan', $tempat))->assertSessionHas('error');

        $terbit = TempatMakan::where('slug', 'mie-ayam-bu-sri-gonilan')->first();
        $this->post(route('admin.tempat.sembunyikan', $terbit))->assertSessionHas('success');
        $this->get('/tempat/'.$terbit->slug)->assertNotFound();
        $this->post(route('admin.tempat.terbitkan', $terbit))->assertSessionHas('success');
        $this->get('/tempat/'.$terbit->slug)->assertOk();

        $this->delete(route('admin.tempat.destroy', $terbit))->assertRedirect(route('admin.tempat.index'));
        $this->assertModelMissing($terbit);
    }

    public function test_kategori_yang_dipakai_tidak_bisa_dihapus(): void
    {
        $dipakai = Kategori::has('menu')->first();
        $this->actingAs($this->admin)->delete(route('admin.kategori.destroy', $dipakai))->assertSessionHas('error');
        $this->assertModelExists($dipakai);

        $this->post(route('admin.kategori.store'), ['nama' => 'Seafood'])->assertSessionHas('success');
        $baru = Kategori::where('nama', 'Seafood')->first();
        $this->delete(route('admin.kategori.destroy', $baru))->assertSessionHas('success');
        $this->assertModelMissing($baru);
    }

    public function test_rating_unik_per_customer_dan_menu(): void
    {
        $customer = User::where('email', 'mahasiswa@jajanyuk.test')->first();
        $menu = Menu::whereHas('tempatMakan', fn ($q) => $q->terbit())->first();

        $this->actingAs($customer)->post(route('rating.store', $menu), ['rating' => 2])->assertSessionHas('success');
        $this->post(route('rating.store', $menu), ['rating' => 5]);
        $this->assertSame(1, Rating::where('user_id', $customer->id)->where('menu_id', $menu->id)->count());
        $this->assertSame(5, Rating::where('user_id', $customer->id)->where('menu_id', $menu->id)->value('rating'));
        $this->post(route('rating.store', $menu), ['rating' => 9])->assertSessionHasErrors('rating');

        // Pemilik tidak bisa memberi rating
        $this->actingAs($this->pemilik)->post(route('rating.store', $menu), ['rating' => 5])->assertForbidden();
    }
}
