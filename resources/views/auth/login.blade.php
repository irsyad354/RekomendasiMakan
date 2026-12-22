@extends('layouts.app')

@section('title', $cfg['judul'])

@section('content')
    <div class="mx-auto max-w-md px-4 py-12 sm:py-16">
        <div class="card p-6 sm:p-8">
            <span class="grid size-12 place-items-center rounded-2xl bg-primary-soft text-lg text-primary"><i class="fa-solid {{ $cfg['icon'] }}"></i></span>
            <h1 class="mt-4 text-2xl font-semibold tracking-tight">{{ $cfg['judul'] }}</h1>
            <p class="mt-1 text-sm text-muted">{{ $cfg['sub'] }}</p>

            <form method="POST" action="{{ route("auth.$peran.login.submit") }}" class="mt-6 space-y-4" novalidate>
                @csrf
                <div>
                    <label for="email" class="label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" @class(['input', 'input-error' => $errors->has('email')])>
                    <x-field-error name="email" />
                </div>
                <div>
                    <label for="password" class="label">Kata sandi</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" @class(['input', 'input-error' => $errors->has('password')])>
                    <x-field-error name="password" />
                </div>
                <label class="flex items-center gap-2 text-sm text-muted">
                    <input type="checkbox" name="remember" value="1" class="size-4 rounded accent-primary"> Ingat saya
                </label>
                <button class="btn btn-primary w-full py-3">Masuk</button>
            </form>

            <div class="mt-6 border-t border-line pt-5 text-center text-sm text-muted">
                @if ($cfg['register'])
                    Belum punya akun? <a href="{{ route("auth.$peran.register") }}" class="font-medium text-primary hover:underline">Daftar</a>
                @else
                    Akun admin dibuat oleh tim. Lupa kata sandi? Hubungi tim pengelola.
                @endif
            </div>
        </div>
        <p class="mt-4 text-center text-sm"><a href="{{ route('auth.select-role') }}" class="text-muted hover:text-primary"><i class="fa-solid fa-arrow-left mr-1"></i> Pilih jenis akun lain</a></p>
    </div>
@endsection
