@extends('layouts.app')

@section('title', 'Daftar Akun Customer – JajanYuk')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-3xl border border-accent p-8 shadow-md">
        
        <div class="text-center mb-8">
            <div class="w-14 h-14 rounded-2xl bg-amber-100 text-primary mx-auto flex items-center justify-center text-xl mb-3">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h1 class="text-2xl font-black text-secondary">Daftar Customer</h1>
            <p class="text-xs text-gray-500 mt-1">Buat akun untuk memberikan rating pada menu kuliner favorit di sekitar UMS.</p>
        </div>

        <form action="{{ route('auth.customer.register.submit') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-secondary mb-1">Nama Lengkap</label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name') }}" 
                       required 
                       placeholder="Contoh: Budi Santoso"
                       class="w-full px-4 py-3 rounded-2xl bg-bglight border border-accent text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition">
            </div>

            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-secondary mb-1">Alamat Email</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       placeholder="nama@email.com"
                       class="w-full px-4 py-3 rounded-2xl bg-bglight border border-accent text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition">
            </div>

            <div>
                <label for="no_telp" class="block text-xs font-bold uppercase tracking-wider text-secondary mb-1">Nomor WhatsApp / HP (Opsional)</label>
                <input type="text" 
                       id="no_telp" 
                       name="no_telp" 
                       value="{{ old('no_telp') }}" 
                       placeholder="081234567890"
                       class="w-full px-4 py-3 rounded-2xl bg-bglight border border-accent text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-secondary mb-1">Kata Sandi</label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       required 
                       placeholder="Minimal 8 karakter"
                       class="w-full px-4 py-3 rounded-2xl bg-bglight border border-accent text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition">
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-secondary mb-1">Konfirmasi Kata Sandi</label>
                <input type="password" 
                       id="password_confirmation" 
                       name="password_confirmation" 
                       required 
                       placeholder="Ulangi kata sandi"
                       class="w-full px-4 py-3 rounded-2xl bg-bglight border border-accent text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition">
            </div>

            <button type="submit" 
                    class="w-full py-3.5 rounded-2xl bg-primary hover:bg-primary-dark text-white text-sm font-bold shadow-md shadow-primary/20 hover:shadow-lg transition-all duration-200 mt-2">
                Daftar Sebagai Customer
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-accent text-center text-xs text-gray-600">
            Sudah memiliki akun? 
            <a href="{{ route('auth.customer.login') }}" class="font-bold text-primary hover:underline">
                Login di sini
            </a>
        </div>

    </div>
</div>
@endsection
