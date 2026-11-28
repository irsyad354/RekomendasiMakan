<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman pilihan peran akun sebelum login.
     */
    public function selectRole(): View
    {
        return view('auth.select-role');
    }

    /**
     * Menampilkan form login khusus Customer.
     */
    public function showCustomerLogin(): View
    {
        return view('auth.customer-login');
    }

    /**
     * Memproses login Customer.
     */
    public function loginCustomer(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password'], 'role' => 'customer'], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('customer.dashboard'))
                ->with('success', 'Selamat datang kembali di JajanYuk!');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak cocok untuk akun Customer.',
        ])->onlyInput('email');
    }

    /**
     * Menampilkan form registrasi akun Customer baru.
     */
    public function showCustomerRegister(): View
    {
        return view('auth.customer-register');
    }

    /**
     * Memproses pendaftaran Customer baru.
     */
    public function registerCustomer(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_telp' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'no_telp' => $validated['no_telp'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('customer.dashboard')
            ->with('success', 'Akun Customer berhasil didaftarkan! Sekarang kamu bisa memberikan rating menu.');
    }

    /**
     * Menampilkan form login khusus Pemilik Toko.
     */
    public function showPemilikLogin(): View
    {
        return view('auth.pemilik-login');
    }

    /**
     * Memproses login Pemilik Toko.
     */
    public function loginPemilik(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password'], 'role' => 'pemilik_toko'], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('pemilik.dashboard'))
                ->with('success', 'Selamat datang di Panel Pemilik Toko JajanYuk!');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak cocok untuk akun Pemilik Toko.',
        ])->onlyInput('email');
    }

    /**
     * Menampilkan form registrasi akun Pemilik Toko baru.
     */
    public function showPemilikRegister(): View
    {
        return view('auth.pemilik-register');
    }

    /**
     * Memproses pendaftaran Pemilik Toko baru.
     */
    public function registerPemilik(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_telp' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'no_telp' => $validated['no_telp'],
            'password' => Hash::make($validated['password']),
            'role' => 'pemilik_toko',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('pemilik.dashboard')
            ->with('success', 'Akun Pemilik Toko berhasil dibuat! Silakan mulai kelola data tempat makan Anda.');
    }

    /**
     * Menampilkan form login khusus Admin.
     */
    public function showAdminLogin(): View
    {
        return view('auth.admin-login');
    }

    /**
     * Memproses login Admin.
     */
    public function loginAdmin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password'], 'role' => 'admin'], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang di Panel Administrator JajanYuk!');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak cocok untuk akun Administrator.',
        ])->onlyInput('email');
    }

    /**
     * Mengeluarkan pengguna dari sesi (Logout).
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('info', 'Anda telah berhasil keluar (logout).');
    }
}
