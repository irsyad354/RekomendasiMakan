<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Pengajuan;
use App\Models\Rating;
use App\Models\TempatMakan;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            ['label' => 'Tempat terbit', 'nilai' => TempatMakan::terbit()->count(), 'icon' => 'fa-store', 'url' => route('admin.tempat.index', ['status' => 'terbit'])],
            ['label' => 'Menunggu diperiksa', 'nilai' => Pengajuan::where('status', 'menunggu')->count(), 'icon' => 'fa-hourglass-half', 'url' => route('admin.pengajuan.index')],
            ['label' => 'Total menu', 'nilai' => Menu::count(), 'icon' => 'fa-bowl-food', 'url' => route('admin.tempat.index')],
            ['label' => 'Kategori', 'nilai' => Kategori::count(), 'icon' => 'fa-tags', 'url' => route('admin.kategori.index')],
            ['label' => 'Pemilik toko', 'nilai' => User::where('role', 'pemilik_toko')->count(), 'icon' => 'fa-user-tie', 'url' => route('admin.pengguna.index')],
            ['label' => 'Rating', 'nilai' => Rating::count(), 'icon' => 'fa-star', 'url' => route('admin.rating.index')],
        ];

        $antrean = Pengajuan::with(['tempatMakan', 'pengaju'])
            ->where('status', 'menunggu')
            ->oldest()
            ->take(5)
            ->get();

        $tanpaPemilik = TempatMakan::whereNull('user_id')->count();

        return view('admin.dashboard', compact('stats', 'antrean', 'tanpaPemilik'));
    }
}
