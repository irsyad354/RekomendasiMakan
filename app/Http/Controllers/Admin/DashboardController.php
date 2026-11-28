<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Pengajuan;
use App\Models\TempatMakan;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilan dashboard administrator JajanYuk.
     */
    public function index(): View
    {
        $stats = [
            'total_users' => User::count(),
            'total_pemilik' => User::where('role', 'pemilik_toko')->count(),
            'total_customer' => User::where('role', 'customer')->count(),
            'total_tempat_makan' => TempatMakan::count(),
            'tempat_menunggu_verifikasi' => TempatMakan::where('status_publikasi', 'menunggu_verifikasi')->count(),
            'total_menu' => Menu::count(),
            'total_kategori' => Kategori::count(),
        ];

        $pengajuanTerbaru = Pengajuan::with(['tempatMakan', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pengajuanTerbaru'));
    }
}
