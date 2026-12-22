<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

/**
 * Daftar pemilik toko & customer (FR-11.5) dan reset password manual (OQ-10).
 */
class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $peran = $request->query('peran') === 'customer' ? 'customer' : 'pemilik_toko';
        $q = trim((string) $request->query('q', ''));

        $query = User::where('role', $peran)->latest();
        if ($q !== '') {
            $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
        }

        $peran === 'pemilik_toko'
            ? $query->with('tempatMakan:id,user_id,nama,status')
            : $query->withCount('ratings');

        return view('admin.pengguna.index', [
            'penggunaList' => $query->paginate(20)->withQueryString(),
            'peran' => $peran,
            'q' => $q,
        ]);
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 403);

        $data = $request->validate(
            ['password_baru' => ['required', Password::min(8)]],
            [],
            ['password_baru' => 'kata sandi baru'],
        );

        $user->update(['password' => $data['password_baru']]);

        return back()->with('success', 'Kata sandi '.$user->name.' sudah diganti. Sampaikan kata sandi baru secara langsung.');
    }
}
