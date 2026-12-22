@extends('layouts.panel')

@section('title', 'Admin')
@section('heading', 'Ringkasan')
@section('subheading', 'Halo '.auth()->user()->name.'. Ini kondisi data JajanYuk hari ini.')
@section('actions')
    <a href="{{ route('kelola.tempat.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Input tempat baru</a>
@endsection

@section('content')
    <div class="grid grid-cols-2 gap-3 md:grid-cols-3">
        @foreach ($stats as $s)
            <a href="{{ $s['url'] }}" class="card group flex items-center gap-4 p-4 transition hover:shadow-lift">
                <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-primary-soft text-primary"><i class="fa-solid {{ $s['icon'] }}"></i></span>
                <div>
                    <p class="text-2xl font-semibold tabular-nums">{{ $s['nilai'] }}</p>
                    <p class="text-xs text-muted">{{ $s['label'] }}</p>
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-[1.4fr_1fr]">
        <section class="card p-5">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold">Antrean pengajuan</h2>
                <a href="{{ route('admin.pengajuan.index') }}" class="text-sm text-primary hover:underline">Lihat semua</a>
            </div>
            @if ($antrean->isEmpty())
                <p class="mt-6 rounded-xl bg-cream px-4 py-8 text-center text-sm text-muted"><i class="fa-solid fa-mug-hot mb-2 block text-xl text-primary/60"></i> Tidak ada pengajuan yang menunggu.</p>
            @else
                <ul class="mt-4 divide-y divide-line/70">
                    @foreach ($antrean as $p)
                        <li class="flex items-center justify-between gap-3 py-3">
                            <div class="min-w-0">
                                <p class="truncate font-medium">{{ $p->tempatMakan?->nama }}</p>
                                <p class="text-xs text-muted">{{ $p->pengaju?->name }} · masuk {{ $p->created_at->diffForHumans() }}</p>
                            </div>
                            <a href="{{ route('admin.pengajuan.show', $p) }}" class="btn btn-soft btn-sm shrink-0">Periksa</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="card p-5">
            <h2 class="font-semibold">Pintasan</h2>
            <ul class="mt-4 space-y-2 text-sm">
                <li><a href="{{ route('admin.tempat.index', ['status' => 'tanpa-pemilik']) }}" class="nav-link"><i class="fa-solid fa-user-slash w-4"></i> <span class="flex-1">Tempat tanpa pemilik</span> <span class="text-xs">{{ $tanpaPemilik }}</span></a></li>
                <li><a href="{{ route('admin.tempat.index', ['status' => 'draft']) }}" class="nav-link"><i class="fa-regular fa-file w-4"></i> Draf yang belum terbit</a></li>
                <li><a href="{{ route('admin.kategori.index') }}" class="nav-link"><i class="fa-solid fa-tags w-4"></i> Kelola kategori</a></li>
                <li><a href="{{ route('admin.pengguna.index') }}" class="nav-link"><i class="fa-solid fa-user-tie w-4"></i> Daftar pemilik toko</a></li>
            </ul>
        </section>
    </div>
@endsection
