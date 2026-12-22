<?php

namespace App\Http\Controllers\Kelola;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\TempatMakan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

/**
 * Kelola menu & harga (F-08). Pada tempat Terbit, perubahan langsung tayang.
 */
class MenuController extends Controller
{
    public function create(TempatMakan $tempat): View
    {
        Gate::authorize('update', $tempat);

        return view('kelola.menu.form', [
            'tempat' => $tempat,
            'menu' => new Menu(['is_tersedia' => true]),
            'kategoriList' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request, TempatMakan $tempat): RedirectResponse
    {
        Gate::authorize('update', $tempat);
        $data = $this->validasi($request);

        $menu = new Menu($data);
        $menu->tempat_makan_id = $tempat->id;
        if ($request->hasFile('foto')) {
            $menu->foto = $request->file('foto')->store('foto-menu', 'public');
        }
        $menu->save();

        return $this->kembali($tempat, 'Menu "'.$menu->nama_menu.'" ditambahkan.'.$this->catatanTayang($tempat));
    }

    public function edit(TempatMakan $tempat, Menu $menu): View
    {
        Gate::authorize('update', $tempat);
        abort_unless($menu->tempat_makan_id === $tempat->id, 404);

        return view('kelola.menu.form', [
            'tempat' => $tempat,
            'menu' => $menu,
            'kategoriList' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, TempatMakan $tempat, Menu $menu): RedirectResponse
    {
        Gate::authorize('update', $tempat);
        abort_unless($menu->tempat_makan_id === $tempat->id, 404);
        $data = $this->validasi($request);

        $menu->fill($data);
        $hapusLama = $request->boolean('hapus_foto') || $request->hasFile('foto');
        if ($hapusLama && $menu->getOriginal('foto') && ! str_starts_with($menu->getOriginal('foto'), 'http')) {
            Storage::disk('public')->delete($menu->getOriginal('foto'));
        }
        if ($hapusLama) {
            $menu->foto = null;
        }
        if ($request->hasFile('foto')) {
            $menu->foto = $request->file('foto')->store('foto-menu', 'public');
        }
        $menu->save();
        $menu->touch(); // tetap perbarui tanggal walau tidak ada kolom yang berubah

        return $this->kembali($tempat, 'Menu "'.$menu->nama_menu.'" diperbarui.'.$this->catatanTayang($tempat));
    }

    public function destroy(TempatMakan $tempat, Menu $menu): RedirectResponse
    {
        Gate::authorize('update', $tempat);
        abort_unless($menu->tempat_makan_id === $tempat->id, 404);

        // FR-08.3: menu terakhir dari tempat Terbit tidak bisa dihapus.
        if ($tempat->status === 'terbit' && $tempat->menu()->count() <= 1) {
            return redirect()->to(route('kelola.tempat.edit', $tempat).'#menu')
                ->with('error', 'Menu terakhir tidak bisa dihapus karena tempat sudah terbit. Tambahkan menu lain terlebih dahulu.');
        }

        $menu->delete();

        return $this->kembali($tempat, 'Menu "'.$menu->nama_menu.'" dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama_menu' => ['required', 'string', 'max:150'],
            'harga' => ['required', 'integer', 'min:1', 'max:10000000'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'foto' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'is_tersedia' => ['nullable', 'boolean'],
        ], [
            'harga.integer' => 'Harga harus angka bulat tanpa titik atau koma, contoh 12000.',
            'harga.min' => 'Harga harus lebih dari 0.',
            'foto.mimes' => 'Foto harus JPG atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ], [
            'nama_menu' => 'nama menu', 'kategori_id' => 'kategori',
        ]);

        unset($data['foto']);
        $data['is_tersedia'] = $request->boolean('is_tersedia');

        return $data;
    }

    private function catatanTayang(TempatMakan $tempat): string
    {
        return $tempat->status === 'terbit' ? ' Perubahan langsung tayang.' : '';
    }

    private function kembali(TempatMakan $tempat, string $pesan): RedirectResponse
    {
        return redirect()->to(route('kelola.tempat.edit', $tempat).'#menu')->with('success', $pesan);
    }
}
