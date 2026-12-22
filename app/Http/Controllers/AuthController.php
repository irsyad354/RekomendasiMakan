<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /** Konfigurasi tampilan per peran. */
    private const PERAN = [
        'customer' => [
            'judul' => 'Masuk sebagai Customer',
            'sub' => 'Masuk untuk memberi rating menu favoritmu.',
            'icon' => 'fa-user-graduate',
            'role' => 'customer',
            'register' => true,
        ],
        'pemilik' => [
            'judul' => 'Masuk sebagai Pemilik Toko',
            'sub' => 'Kelola tempat makan, menu, dan harga Anda.',
            'icon' => 'fa-store',
            'role' => 'pemilik_toko',
            'register' => true,
        ],
        'admin' => [
            'judul' => 'Masuk sebagai Admin',
            'sub' => 'Khusus tim pengelola JajanYuk.',
            'icon' => 'fa-user-shield',
            'role' => 'admin',
            'register' => false,
        ],
    ];

    public function selectRole(): View
    {
        return view('auth.pilih-peran');
    }

    public function showCustomerLogin(Request $request): View
    {
        return $this->formLogin($request, 'customer');
    }

    public function showPemilikLogin(Request $request): View
    {
        return $this->formLogin($request, 'pemilik');
    }

    public function showAdminLogin(Request $request): View
    {
        return $this->formLogin($request, 'admin');
    }

    public function loginCustomer(Request $request): RedirectResponse
    {
        return $this->prosesLogin($request, 'customer');
    }

    public function loginPemilik(Request $request): RedirectResponse
    {
        return $this->prosesLogin($request, 'pemilik');
    }

    public function loginAdmin(Request $request): RedirectResponse
    {
        return $this->prosesLogin($request, 'admin');
    }

    public function showCustomerRegister(): View
    {
        return view('auth.register', ['peran' => 'customer', 'cfg' => self::PERAN['customer']]);
    }

    public function showPemilikRegister(): View
    {
        return view('auth.register', ['peran' => 'pemilik', 'cfg' => self::PERAN['pemilik']]);
    }

    public function registerCustomer(Request $request): RedirectResponse
    {
        return $this->prosesRegister($request, 'customer');
    }

    public function registerPemilik(Request $request): RedirectResponse
    {
        return $this->prosesRegister($request, 'pemilik');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('info', 'Anda sudah keluar.');
    }

    private function formLogin(Request $request, string $peran): View
    {
        // ?kembali=/tempat/slug: kembalikan pengguna ke halaman asal setelah login.
        $kembali = (string) $request->query('kembali', '');
        if (str_starts_with($kembali, '/') && ! str_starts_with($kembali, '//')) {
            $request->session()->put('url.intended', url($kembali));
        }

        return view('auth.login', ['peran' => $peran, 'cfg' => self::PERAN[$peran]]);
    }

    private function prosesLogin(Request $request, string $peran): RedirectResponse
    {
        $cfg = self::PERAN[$peran];
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [], ['password' => 'kata sandi']);

        if (Auth::attempt([...$data, 'role' => $cfg['role']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(Auth::user()->dashboardRoute())
                ->with('success', 'Selamat datang, '.Auth::user()->name.'!');
        }

        // Pesan umum, tidak menyebut bagian yang salah.
        return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
    }

    private function prosesRegister(Request $request, string $peran): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_telp' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'email.unique' => 'Email ini sudah dipakai. Silakan masuk atau gunakan email lain.',
        ], [
            'name' => 'nama', 'no_telp' => 'nomor telepon', 'password' => 'kata sandi',
        ]);

        $user = User::create([...$data, 'role' => self::PERAN[$peran]['role']]);

        Auth::login($user);
        $request->session()->regenerate();

        $pesan = $peran === 'pemilik'
            ? 'Akun berhasil dibuat. Yuk tambahkan tempat makan pertama Anda!'
            : 'Akun berhasil dibuat. Sekarang kamu bisa memberi rating menu.';

        return redirect()->intended($user->dashboardRoute())->with('success', $pesan);
    }
}
