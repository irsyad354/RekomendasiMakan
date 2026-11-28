<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilan dashboard customer (riwayat rating & aktivitas).
     */
    public function index(): View
    {
        $user = Auth::user();
        $ratings = Rating::where('user_id', $user->id)
            ->with(['menu.tempatMakan', 'menu.kategori'])
            ->latest()
            ->get();

        return view('customer.dashboard', compact('user', 'ratings'));
    }
}
