@extends('layouts.app')

@section('title', 'Rating saya')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        <h1 class="text-2xl font-semibold tracking-tight">Halo, {{ \Illuminate\Support\Str::of(auth()->user()->name)->before(' (') }}</h1>
        <p class="mt-1 text-sm text-muted">Riwayat rating menu yang pernah kamu berikan. Buka halaman tempat untuk mengubah rating.</p>

        @if ($ratings->isEmpty())
            <x-empty-state icon="fa-star" judul="Belum ada rating" class="mt-6">
                Coba menu di salah satu tempat, lalu beri bintang di halaman detailnya.
                <x-slot:aksi><a href="{{ route('home') }}" class="btn btn-primary">Jelajahi tempat makan</a></x-slot:aksi>
            </x-empty-state>
        @else
            <ul class="mt-6 space-y-3">
                @foreach ($ratings as $r)
                    <li class="card flex items-center gap-4 p-4">
                        <div class="size-14 shrink-0 overflow-hidden rounded-xl bg-cream-deep">
                            <img src="{{ $r->menu->foto_url ?? asset('images/placeholder.svg') }}" alt="" class="img-cover">
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-medium">{{ $r->menu->nama_menu }}</p>
                            <p class="truncate text-sm text-muted">
                                @if ($r->menu->tempatMakan?->status === 'terbit')
                                    <a href="{{ route('tempat.show', $r->menu->tempatMakan->slug) }}#menu" class="hover:text-primary">{{ $r->menu->tempatMakan->nama }}</a>
                                @else
                                    {{ $r->menu->tempatMakan?->nama }} (tidak tayang)
                                @endif
                                · {{ rupiah($r->menu->harga) }}
                            </p>
                            <p class="mt-1 text-sm text-amber-400" aria-label="{{ $r->rating }} dari 5 bintang">
                                @for ($n = 1; $n <= 5; $n++)<i class="fa-solid fa-star {{ $n <= $r->rating ? '' : 'text-line' }}"></i>@endfor
                                <span class="ml-1 text-xs text-muted">{{ $r->updated_at->diffForHumans() }}</span>
                            </p>
                        </div>
                        <form method="POST" action="{{ route('rating.destroy', $r->menu) }}" data-confirm="Hapus rating untuk {{ $r->menu->nama_menu }}?" data-confirm-label="Hapus">
                            @csrf @method('DELETE')
                            <button class="btn btn-ghost btn-sm" title="Hapus rating"><i class="fa-regular fa-trash-can"></i><span class="sr-only">Hapus</span></button>
                        </form>
                    </li>
                @endforeach
            </ul>
            <div class="mt-6">{{ $ratings->links() }}</div>
        @endif
    </div>
@endsection
