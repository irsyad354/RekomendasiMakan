<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $tempatList = $request->user()->tempatMakan()
            ->with(['fotoUtama', 'pengajuanTerakhir'])
            ->withCount('menu')
            ->withMin('menu', 'harga')
            ->withMax('menu', 'harga')
            ->latest()
            ->get();

        return view('pemilik.dashboard', compact('tempatList'));
    }
}
