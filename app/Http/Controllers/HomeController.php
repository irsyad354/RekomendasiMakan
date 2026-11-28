<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\TempatMakan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman beranda aplikasi JajanYuk.
     */
    public function index(Request $request): View
    {
        $search = $request->query('q');
        $selectedCategory = $request->query('kategori');

        $kategoriList = Kategori::withCount('menu')->get();

        $query = TempatMakan::query()
            ->where('status_publikasi', 'terbit')
            ->with(['fotoUtama', 'jamBuka', 'menu.ratings', 'menu.kategori']);

        if ($search) {
            $query->where(function ($q) use ($search): void {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhereHas('menu', function ($menuQ) use ($search): void {
                        $menuQ->where('nama_menu', 'like', "%{$search}%");
                    });
            });
        }

        if ($selectedCategory) {
            $query->whereHas('menu', function ($q) use ($selectedCategory): void {
                $q->whereHas('kategori', function ($katQ) use ($selectedCategory): void {
                    $katQ->where('slug', $selectedCategory);
                });
            });
        }

        $tempatMakanList = $query->latest()->get();

        return view('welcome', compact('tempatMakanList', 'kategoriList', 'search', 'selectedCategory'));
    }

    /**
     * Menampilkan halaman detail tempat makan dan daftar menunya.
     */
    public function detail(string $slug): View
    {
        $tempatMakan = TempatMakan::where('slug', $slug)
            ->where('status_publikasi', 'terbit')
            ->with(['fotoTempat', 'jamBuka', 'menu.ratings', 'menu.kategori', 'user'])
            ->firstOrFail();

        return view('tempat-makan.detail', compact('tempatMakan'));
    }
}
