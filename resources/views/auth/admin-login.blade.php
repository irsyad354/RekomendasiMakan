@extends('layouts.app')

@section('title', 'Login Administrator – JajanYuk')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-3xl border border-accent p-8 shadow-md">
        
        <div class="text-center mb-8">
            <div class="w-14 h-14 rounded-2xl bg-gray-100 text-gray-800 mx-auto flex items-center justify-center text-xl mb-3">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <h1 class="text-2xl font-black text-secondary">Login Administrator</h1>
            <p class="text-xs text-gray-500 mt-1">Area khusus staf pengelola sistem rekomendasi JajanYuk UMS.</p>
        </div>

        <form action="{{ route('auth.admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-secondary mb-1">Email Administrator</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       placeholder="admin@jajanyuk.test"
                       class="w-full px-4 py-3 rounded-2xl bg-bglight border border-accent text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-800 focus:border-gray-800 transition">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-secondary mb-1">Kata Sandi</label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       required 
                       placeholder="••••••••"
                       class="w-full px-4 py-3 rounded-2xl bg-bglight border border-accent text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-800 focus:border-gray-800 transition">
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center gap-2 cursor-pointer text-gray-600">
                    <input type="checkbox" name="remember" class="rounded text-gray-800 focus:ring-gray-800">
                    <span>Ingat Saya</span>
                </label>
                <a href="{{ route('auth.select-role') }}" class="text-primary hover:underline font-medium">Ganti Peran</a>
            </div>

            <button type="submit" 
                    class="w-full py-3.5 rounded-2xl bg-gray-900 hover:bg-black text-white text-sm font-bold shadow-md hover:shadow-lg transition-all duration-200 mt-2">
                Masuk Administrator
            </button>
        </form>

        <!-- Akun Demo Hint -->
        <div class="mt-6 p-3 rounded-2xl bg-gray-50 border border-gray-200 text-[11px] text-gray-700 space-y-0.5">
            <span class="font-bold block text-gray-900">Kredensial Default Admin:</span>
            <div>Email: <code class="font-mono bg-white px-1.5 py-0.5 rounded border border-gray-200">admin@jajanyuk.test</code></div>
            <div>Password: <code class="font-mono bg-white px-1.5 py-0.5 rounded border border-gray-200">password</code></div>
        </div>

        <div class="mt-6 pt-6 border-t border-accent text-center text-xs text-gray-500">
            <i class="fa-solid fa-lock text-[10px] mr-1"></i> Tidak tersedia registrasi publik untuk peran Administrator.
        </div>

    </div>
</div>
@endsection
