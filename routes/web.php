<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Kelola;
use App\Http\Controllers\Pemilik;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\RatingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - JajanYuk
|--------------------------------------------------------------------------
*/

// --- 1. PUBLIK (tanpa login) ---
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/peta', [PetaController::class, 'index'])->name('peta');
Route::get('/tempat/{slug}', [HomeController::class, 'detail'])->name('tempat.show');
Route::get('/login', fn () => redirect()->route('auth.select-role'))->name('login');

// --- 2. AUTENTIKASI ---
Route::middleware('guest')->prefix('auth')->name('auth.')->group(function (): void {
    Route::get('/pilih-peran', [AuthController::class, 'selectRole'])->name('select-role');

    Route::prefix('customer')->name('customer.')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showCustomerLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'loginCustomer'])->middleware('throttle:5,15')->name('login.submit');
        Route::get('/register', [AuthController::class, 'showCustomerRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'registerCustomer'])->name('register.submit');
    });

    Route::prefix('pemilik')->name('pemilik.')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showPemilikLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'loginPemilik'])->middleware('throttle:5,15')->name('login.submit');
        Route::get('/register', [AuthController::class, 'showPemilikRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'registerPemilik'])->name('register.submit');
    });

    // Admin tanpa registrasi publik (akun dibuat lewat seeder).
    Route::prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showAdminLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'loginAdmin'])->middleware('throttle:5,15')->name('login.submit');
    });
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// --- 3. CUSTOMER ---
Route::middleware(['auth', 'role:customer'])->group(function (): void {
    Route::get('/customer/dashboard', [Customer\DashboardController::class, 'index'])->name('customer.dashboard');
    Route::post('/menu/{menu}/rating', [RatingController::class, 'store'])->name('rating.store');
    Route::delete('/menu/{menu}/rating', [RatingController::class, 'destroy'])->name('rating.destroy');
});

// --- 4. PEMILIK TOKO ---
Route::middleware(['auth', 'role:pemilik_toko'])->prefix('pemilik')->name('pemilik.')->group(function (): void {
    Route::get('/dashboard', [Pemilik\DashboardController::class, 'index'])->name('dashboard');
    Route::post('/tempat/{tempat}/ajukan', [Pemilik\PengajuanController::class, 'ajukan'])->name('pengajuan.ajukan');
    Route::post('/tempat/{tempat}/tarik', [Pemilik\PengajuanController::class, 'tarik'])->name('pengajuan.tarik');
});

// --- 5. KELOLA DATA TEMPAT (pemilik untuk miliknya, admin untuk semua; diatur Policy) ---
Route::middleware(['auth', 'role:pemilik_toko,admin'])->prefix('kelola')->name('kelola.')->group(function (): void {
    Route::get('/tempat/baru', [Kelola\TempatController::class, 'create'])->name('tempat.create');
    Route::post('/tempat', [Kelola\TempatController::class, 'store'])->name('tempat.store');
    Route::get('/tempat/{tempat}', [Kelola\TempatController::class, 'edit'])->name('tempat.edit');
    Route::put('/tempat/{tempat}', [Kelola\TempatController::class, 'update'])->name('tempat.update');

    Route::post('/tempat/{tempat}/foto', [Kelola\FotoController::class, 'store'])->name('foto.store');
    Route::post('/tempat/{tempat}/foto/{foto}/utama', [Kelola\FotoController::class, 'utama'])->name('foto.utama');
    Route::delete('/tempat/{tempat}/foto/{foto}', [Kelola\FotoController::class, 'destroy'])->name('foto.destroy');

    Route::get('/tempat/{tempat}/menu/baru', [Kelola\MenuController::class, 'create'])->name('menu.create');
    Route::post('/tempat/{tempat}/menu', [Kelola\MenuController::class, 'store'])->name('menu.store');
    Route::get('/tempat/{tempat}/menu/{menu}', [Kelola\MenuController::class, 'edit'])->name('menu.edit');
    Route::put('/tempat/{tempat}/menu/{menu}', [Kelola\MenuController::class, 'update'])->name('menu.update');
    Route::delete('/tempat/{tempat}/menu/{menu}', [Kelola\MenuController::class, 'destroy'])->name('menu.destroy');
});

// --- 6. ADMINISTRATOR ---
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/pengajuan', [Admin\PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/{pengajuan}', [Admin\PengajuanController::class, 'show'])->name('pengajuan.show');
    Route::post('/pengajuan/{pengajuan}/setujui', [Admin\PengajuanController::class, 'setujui'])->name('pengajuan.setujui');
    Route::post('/pengajuan/{pengajuan}/tolak', [Admin\PengajuanController::class, 'tolak'])->name('pengajuan.tolak');

    Route::get('/tempat', [Admin\TempatController::class, 'index'])->name('tempat.index');
    Route::post('/tempat/{tempat}/terbitkan', [Admin\TempatController::class, 'terbitkan'])->name('tempat.terbitkan');
    Route::post('/tempat/{tempat}/sembunyikan', [Admin\TempatController::class, 'sembunyikan'])->name('tempat.sembunyikan');
    Route::delete('/tempat/{tempat}', [Admin\TempatController::class, 'destroy'])->name('tempat.destroy');

    Route::get('/kategori', [Admin\KategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [Admin\KategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{kategori}', [Admin\KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{kategori}', [Admin\KategoriController::class, 'destroy'])->name('kategori.destroy');

    Route::get('/pengguna', [Admin\PenggunaController::class, 'index'])->name('pengguna.index');
    Route::put('/pengguna/{user}/password', [Admin\PenggunaController::class, 'resetPassword'])->name('pengguna.password');

    Route::get('/rating', [Admin\RatingController::class, 'index'])->name('rating.index');
    Route::delete('/rating/{rating}', [Admin\RatingController::class, 'destroy'])->name('rating.destroy');
});
