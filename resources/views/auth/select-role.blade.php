@extends('layouts.app')

@section('title', 'Pilih Peran Akun – JajanYuk')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center max-w-xl mx-auto mb-12">
        <span class="inline-block px-3 py-1 rounded-full bg-accent text-secondary text-xs font-bold uppercase tracking-wider mb-3">
            Sistem Masuk Akun
        </span>
        <h1 class="text-3xl sm:text-4xl font-black text-secondary">
            Pilih Jenis Akun Anda
        </h1>
        <p class="text-sm text-gray-600 mt-3 leading-relaxed">
            Masuk sesuai dengan peran Anda di <strong>JajanYuk</strong> untuk mendapatkan pengalaman terbaik.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- 1. Customer -->
        <div class="bg-white rounded-3xl border border-accent p-8 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between text-center group">
            <div>
                <div class="w-16 h-16 rounded-2xl bg-amber-100 text-primary mx-auto flex items-center justify-center text-2xl group-hover:scale-110 transition mb-6 shadow-sm">
                    <i class="fa-solid fa-user"></i>
                </div>
                <h2 class="text-xl font-black text-secondary mb-2">Customer</h2>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Mahasiswa UMS & masyarakat umum yang ingin menjelajah kuliner, melihat detail harga, dan memberi rating pada menu makanan.
                </p>
            </div>
            <div class="mt-8 space-y-3">
                <a href="{{ route('auth.customer.login') }}" 
                   class="w-full inline-flex items-center justify-center gap-2 py-3 rounded-2xl bg-primary hover:bg-primary-dark text-white text-xs font-bold transition shadow-sm">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i> Login Customer
                </a>
                <a href="{{ route('auth.customer.register') }}" 
                   class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-2xl bg-accent hover:bg-amber-200 text-secondary text-xs font-semibold transition">
                    Daftar Akun Baru
                </a>
            </div>
        </div>

        <!-- 2. Pemilik Toko -->
        <div class="bg-white rounded-3xl border-2 border-primary/40 p-8 shadow-md hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between text-center group relative">
            <div class="absolute -top-3.5 left-1/2 -translate-x-1/2">
                <span class="px-3 py-1 rounded-full bg-primary text-white text-[10px] font-bold uppercase tracking-wider shadow-sm">
                    Mitra Kuliner
                </span>
            </div>
            <div>
                <div class="w-16 h-16 rounded-2xl bg-orange-100 text-secondary mx-auto flex items-center justify-center text-2xl group-hover:scale-110 transition mb-6 shadow-sm">
                    <i class="fa-solid fa-store"></i>
                </div>
                <h2 class="text-xl font-black text-secondary mb-2">Pemilik Toko</h2>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Pengelola warung makan yang ingin mendaftarkan tempat usahanya, mengelola jam operasional, menu, harga, dan pengajuan verifikasi.
                </p>
            </div>
            <div class="mt-8 space-y-3">
                <a href="{{ route('auth.pemilik.login') }}" 
                   class="w-full inline-flex items-center justify-center gap-2 py-3 rounded-2xl bg-secondary hover:bg-secondary/90 text-white text-xs font-bold transition shadow-sm">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i> Login Pemilik Toko
                </a>
                <a href="{{ route('auth.pemilik.register') }}" 
                   class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-2xl bg-accent hover:bg-amber-200 text-secondary text-xs font-semibold transition">
                    Daftar Mitra Toko
                </a>
            </div>
        </div>

        <!-- 3. Admin -->
        <div class="bg-white rounded-3xl border border-accent p-8 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between text-center group">
            <div>
                <div class="w-16 h-16 rounded-2xl bg-gray-100 text-gray-700 mx-auto flex items-center justify-center text-2xl group-hover:scale-110 transition mb-6 shadow-sm">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h2 class="text-xl font-black text-secondary mb-2">Administrator</h2>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Staf pengelola platform JajanYuk untuk memverifikasi pengajuan tempat makan baru, kelola data master, dan akun pemilik toko.
                </p>
            </div>
            <div class="mt-8 space-y-3">
                <a href="{{ route('auth.admin.login') }}" 
                   class="w-full inline-flex items-center justify-center gap-2 py-3 rounded-2xl bg-gray-800 hover:bg-black text-white text-xs font-bold transition shadow-sm">
                    <i class="fa-solid fa-lock"></i> Login Admin
                </a>
                <span class="block text-[11px] text-gray-400 py-1">
                    Registrasi via internal pengelola
                </span>
            </div>
        </div>

    </div>

    <!-- Info Bantuan -->
    <div class="mt-12 text-center text-xs text-gray-500">
        Butuh bantuan terkait akun? <a href="{{ route('home') }}" class="text-primary font-semibold hover:underline">Kembali ke Beranda</a>
    </div>
</div>
@endsection
