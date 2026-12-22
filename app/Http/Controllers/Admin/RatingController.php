<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/** Moderasi rating sederhana. */
class RatingController extends Controller
{
    public function index(): View
    {
        $ratings = Rating::with(['user', 'menu.tempatMakan'])->latest('updated_at')->paginate(25);

        return view('admin.rating.index', compact('ratings'));
    }

    public function destroy(Rating $rating): RedirectResponse
    {
        $rating->delete();

        return back()->with('success', 'Rating dihapus.');
    }
}
