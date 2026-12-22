@extends('layouts.panel')

@section('title', 'Tempat saya')
@section('heading', 'Tempat saya')
@section('subheading', 'Kelola data, menu, dan status pengajuan tempat makan Anda.')
@section('actions')
    <a href="{{ route('kelola.tempat.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah tempat</a>
@endsection

@section('content')
    @if ($tempatList->isEmpty())
        <x-empty-state icon="fa-store" judul="Belum ada tempat makan">
            Mulai dengan mengisi nama dan alamat. Anda bisa menyimpan sebagai draf dan melengkapinya nanti.
            <x-slot:aksi><a href="{{ route('kelola.tempat.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah tempat pertama</a></x-slot:aksi>
        </x-empty-state>

        <ol class="mt-6 grid gap-3 sm:grid-cols-3">
            @foreach (['Isi data tempat, jam buka, dan foto', 'Tambahkan menu beserta harga', 'Kirim untuk diperiksa admin'] as $i => $langkah)
                <li class="card flex items-center gap-3 p-4 text-sm">
                    <span class="grid size-8 shrink-0 place-items-center rounded-full bg-primary-soft font-semibold text-primary-dark">{{ $i + 1 }}</span>{{ $langkah }}
                </li>
            @endforeach
        </ol>
    @else
        <div class="grid gap-4">
            @foreach ($tempatList as $t)
                <article class="card flex flex-col gap-4 p-4 sm:flex-row sm:items-center">
                    <div class="aspect-[4/3] w-full shrink-0 overflow-hidden rounded-xl bg-cream-deep sm:w-36">
                        <img src="{{ $t->fotoUtama?->url ?? asset('images/placeholder.svg') }}" alt="" class="img-cover">
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-semibold">{{ $t->nama }}</h2>
                            <x-badge-status :status="$t->status" />
                        </div>
                        <p class="mt-1 text-sm text-muted">
                            {{ $t->menu_count }} menu
                            @if ($t->menu_min_harga !== null) · {{ rupiah($t->menu_min_harga) }} – {{ rupiah($t->menu_max_harga) }} @endif
                            · diubah {{ $t->updated_at->diffForHumans() }}
                        </p>
                        @if ($t->status === 'ditolak' && $t->pengajuanTerakhir?->alasan_penolakan)
                            <p class="mt-2 rounded-lg bg-danger-soft px-3 py-2 text-sm text-danger">
                                <span class="font-medium">Alasan ditolak:</span> {{ $t->pengajuanTerakhir->alasan_penolakan }}
                            </p>
                        @elseif ($t->status === 'menunggu')
                            <p class="mt-2 text-sm text-amber-700"><i class="fa-solid fa-hourglass-half mr-1"></i> Sedang diperiksa admin sejak {{ $t->pengajuanTerakhir?->created_at?->diffForHumans() }}.</p>
                        @elseif ($t->status === 'disembunyikan')
                            <p class="mt-2 text-sm text-muted"><i class="fa-solid fa-eye-slash mr-1"></i> Disembunyikan admin. Hubungi tim pengelola untuk informasi.</p>
                        @endif
                    </div>
                    <div class="flex gap-2 sm:flex-col">
                        <a href="{{ route('kelola.tempat.edit', $t) }}" class="btn btn-primary flex-1">
                            {{ $t->status === 'menunggu' ? 'Lihat' : 'Kelola' }}
                        </a>
                        @if ($t->status === 'terbit')
                            <a href="{{ route('tempat.show', $t->slug) }}" target="_blank" class="btn btn-outline flex-1"><i class="fa-solid fa-arrow-up-right-from-square text-xs"></i> Publik</a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
