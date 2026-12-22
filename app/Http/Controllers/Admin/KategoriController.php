<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index(): View
    {
        $kategoriList = Kategori::withCount('menu')->orderBy('nama')->get();

        return view('admin.kategori.index', compact('kategoriList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        Kategori::create([...$data, 'slug' => $this->slug($data['nama'])]);

        return back()->with('success', 'Kategori "'.$data['nama'].'" ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $data = $this->validasi($request, $kategori);
        $kategori->update([...$data, 'slug' => $this->slug($data['nama'], $kategori->id)]);

        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        $jumlah = $kategori->menu()->count();
        if ($jumlah > 0) {
            return back()->with('error', "Kategori \"{$kategori->nama}\" masih dipakai {$jumlah} menu. Pindahkan menu tersebut ke kategori lain terlebih dahulu.");
        }

        $kategori->delete();

        return back()->with('success', 'Kategori dihapus.');
    }

    private function validasi(Request $request, ?Kategori $kategori = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('kategori', 'nama')->ignore($kategori?->id)],
            'deskripsi' => ['nullable', 'string', 'max:255'],
        ], ['nama.unique' => 'Nama kategori sudah ada.'], ['nama' => 'nama kategori']);
    }

    private function slug(string $nama, ?int $abaikan = null): string
    {
        $dasar = Str::slug($nama) ?: 'kategori';
        $slug = $dasar;
        $i = 2;
        while (Kategori::where('slug', $slug)->when($abaikan, fn ($q) => $q->where('id', '!=', $abaikan))->exists()) {
            $slug = $dasar.'-'.$i++;
        }

        return $slug;
    }
}
