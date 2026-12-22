@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
    <div class="mx-auto max-w-md px-4 py-12 sm:py-16">
        <div class="card p-6 sm:p-8">
            <span class="grid size-12 place-items-center rounded-2xl bg-primary-soft text-lg text-primary"><i class="fa-solid {{ $cfg['icon'] }}"></i></span>
            <h1 class="mt-4 text-2xl font-semibold tracking-tight">
                {{ $peran === 'pemilik' ? 'Daftarkan warung Anda' : 'Buat akun customer' }}
            </h1>
            <p class="mt-1 text-sm text-muted">
                {{ $peran === 'pemilik' ? 'Gratis. Setelah daftar, isi data tempat lalu kirim untuk diperiksa admin.' : 'Untuk memberi rating menu yang pernah kamu coba.' }}
            </p>

            <form method="POST" action="{{ route("auth.$peran.register.submit") }}" class="mt-6 space-y-4" novalidate>
                @csrf
                <div>
                    <label for="name" class="label">Nama lengkap</label>
                    <input id="name" name="name" value="{{ old('name') }}" required autocomplete="name" @class(['input', 'input-error' => $errors->has('name')])>
                    <x-field-error name="name" />
                </div>
                <div>
                    <label for="email" class="label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" @class(['input', 'input-error' => $errors->has('email')])>
                    <x-field-error name="email" />
                </div>
                <div>
                    <label for="no_telp" class="label">No. HP / WhatsApp <span class="font-normal text-muted">(opsional)</span></label>
                    <input id="no_telp" name="no_telp" type="tel" value="{{ old('no_telp') }}" autocomplete="tel" placeholder="08xxxxxxxxxx" @class(['input', 'input-error' => $errors->has('no_telp')])>
                    <x-field-error name="no_telp" />
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="label">Kata sandi</label>
                        <input id="password" name="password" type="password" required autocomplete="new-password" @class(['input', 'input-error' => $errors->has('password')])>
                    </div>
                    <div>
                        <label for="password_confirmation" class="label">Ulangi</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="input">
                    </div>
                </div>
                <x-field-error name="password" />
                <p class="hint -mt-2">Minimal 8 karakter.</p>
                <button class="btn btn-primary w-full py-3">Buat akun</button>
            </form>

            <p class="mt-6 border-t border-line pt-5 text-center text-sm text-muted">
                Sudah punya akun? <a href="{{ route("auth.$peran.login") }}" class="font-medium text-primary hover:underline">Masuk</a>
            </p>
        </div>
    </div>
@endsection
