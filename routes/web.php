<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Pemilik\DashboardController as PemilikDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - JajanYuk
|--------------------------------------------------------------------------
|
| Routing fondasi untuk Website Rekomendasi Tempat Makan Sekitar UMS.
| Rute dipisahkan secara rapi untuk Publik, Customer, Pemilik Toko, dan Admin.
|
*/

// --- 1. RUTE PUBLIK (Dapat diakses tanpa login) ---
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/login', fn () => redirect()->route('auth.select-role'))->name('login');
Route::get('/tempat-makan/{slug}', [HomeController::class, 'detail'])->name('tempat-makan.detail');

// --- 2. RUTE AUTENTIKASI ---
Route::prefix('auth')->name('auth.')->group(function (): void {
    // Halaman pemilih peran login
    Route::get('/pilih-peran', [AuthController::class, 'selectRole'])->name('select-role');

    // Autentikasi Customer
    Route::prefix('customer')->name('customer.')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showCustomerLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'loginCustomer'])->name('login.submit');
        Route::get('/register', [AuthController::class, 'showCustomerRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'registerCustomer'])->name('register.submit');
    });

    // Autentikasi Pemilik Toko
    Route::prefix('pemilik')->name('pemilik.')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showPemilikLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'loginPemilik'])->name('login.submit');
        Route::get('/register', [AuthController::class, 'showPemilikRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'registerPemilik'])->name('register.submit');
    });

    // Autentikasi Admin (tanpa registrasi publik)
    Route::prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showAdminLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'loginAdmin'])->name('login.submit');
    });
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// --- 3. RUTE KHUSUS CUSTOMER (Middleware: role:customer) ---
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function (): void {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
    // NOTE: Fitur CRUD Rating menu makanan akan dikembangkan pada branch feature/menu-rating
});

// --- 4. RUTE KHUSUS PEMILIK TOKO (Middleware: role:pemilik_toko) ---
Route::middleware(['auth', 'role:pemilik_toko'])->prefix('pemilik')->name('pemilik.')->group(function (): void {
    Route::get('/dashboard', [PemilikDashboardController::class, 'index'])->name('dashboard');
    // NOTE: Fitur CRUD Tempat Makan dikembangkan pada branch feature/tempat-makan
    // NOTE: Fitur CRUD Menu & Kategori dikembangkan pada branch feature/menu-rating
    // NOTE: Fitur CRUD Jam Operasional & Pengajuan dikembangkan pada branch feature/jam-pengajuan
});

// --- 5. RUTE KHUSUS ADMINISTRATOR (Middleware: role:admin) ---
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    // NOTE: Fitur Verifikasi Pengajuan & Manajemen Data dikembangkan pada masing-masing branch fitur terkait
});
