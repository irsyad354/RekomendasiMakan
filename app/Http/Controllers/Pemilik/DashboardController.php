<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\TempatMakan;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilan dashboard pemilik toko (daftar tempat makan & status pengajuan).
     */
    public function index(): View
    {
        $user = Auth::user();
        $tempatMakanList = TempatMakan::where('user_id', $user->id)
            ->with(['menu', 'jamBuka', 'pengajuan'])
            ->latest()
            ->get();

        return view('pemilik.dashboard', compact('user', 'tempatMakanList'));
    }
}
