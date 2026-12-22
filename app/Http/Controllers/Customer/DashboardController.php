<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $ratings = $request->user()->ratings()
            ->with(['menu.tempatMakan', 'menu.kategori'])
            ->latest('updated_at')
            ->paginate(15);

        return view('customer.dashboard', compact('ratings'));
    }
}
