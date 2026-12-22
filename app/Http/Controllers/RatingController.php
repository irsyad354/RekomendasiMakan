<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Rating;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    /** Beri atau perbarui rating (1 customer = 1 rating aktif per menu). */
    public function store(Request $request, Menu $menu): RedirectResponse
    {
        abort_unless($menu->tempatMakan?->status === 'terbit', 404);

        $data = $request->validate(['rating' => ['required', 'integer', 'between:1,5']]);

        Rating::updateOrCreate(
            ['user_id' => $request->user()->id, 'menu_id' => $menu->id],
            ['rating' => $data['rating']],
        );

        return back()->with('success', 'Rating untuk "'.$menu->nama_menu.'" tersimpan.');
    }

    public function destroy(Request $request, Menu $menu): RedirectResponse
    {
        Rating::where('user_id', $request->user()->id)->where('menu_id', $menu->id)->delete();

        return back()->with('success', 'Rating dihapus.');
    }
}
