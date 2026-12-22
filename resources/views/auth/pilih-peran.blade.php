@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 sm:py-16">
        <div class="text-center">
            <h1 class="text-3xl font-semibold tracking-tight">Masuk ke JajanYuk</h1>
            <p class="mt-2 text-muted">Pilih jenis akunmu. Menjelajah tempat makan tidak perlu login.</p>
        </div>

        <div class="mt-10 grid gap-4 sm:grid-cols-3">
            @foreach ([
                ['customer', 'Customer', 'Mahasiswa & umum. Masuk untuk memberi rating menu.', 'fa-user-graduate', true],
                ['pemilik', 'Pemilik toko', 'Kelola tempat makan, menu, harga, dan jam buka.', 'fa-store', true],
                ['admin', 'Admin', 'Tim pengelola: periksa pengajuan dan kelola data.', 'fa-user-shield', false],
            ] as [$kode, $judul, $sub, $icon, $bisaDaftar])
                <div class="card group flex flex-col p-6 transition hover:-translate-y-0.5 hover:shadow-lift">
                    <span class="grid size-12 place-items-center rounded-2xl bg-primary-soft text-lg text-primary"><i class="fa-solid {{ $icon }}"></i></span>
                    <h2 class="mt-4 font-semibold">{{ $judul }}</h2>
                    <p class="mt-1 flex-1 text-sm text-muted">{{ $sub }}</p>
                    <a href="{{ route("auth.$kode.login") }}" class="btn btn-primary mt-5">Masuk</a>
                    @if ($bisaDaftar)
                        <a href="{{ route("auth.$kode.register") }}" class="btn btn-ghost mt-1">Buat akun</a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endsection
