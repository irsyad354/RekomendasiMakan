@extends('layouts.app')

@section('title', 'Peta kuliner')
@section('description', 'Peta tempat makan di sekitar UMS dalam radius 3 km, lengkap dengan harga dan status buka.')

@section('content')
    <section class="mx-auto max-w-6xl px-4 pt-6 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">Peta kuliner sekitar UMS</h1>
                <p class="mt-1 text-sm text-muted">Pin oranye masih buka, pin abu-abu sedang tutup. Lingkaran putus-putus menandai radius 3 km dari kampus.</p>
            </div>
            <a href="{{ route('home') }}" class="btn btn-outline"><i class="fa-solid fa-list"></i> Lihat sebagai daftar</a>
        </div>

        @if ($tempatList->isEmpty())
            <x-empty-state icon="fa-map-location-dot" judul="Belum ada tempat di peta" class="mt-6">
                Tempat yang sudah terbit dan memiliki titik lokasi akan muncul di sini.
                <x-slot:aksi><a href="{{ route('home') }}" class="btn btn-primary">Kembali ke daftar</a></x-slot:aksi>
            </x-empty-state>
        @else
            <div class="mt-5 grid gap-4 lg:h-[calc(100svh-13rem)] lg:min-h-[34rem] lg:grid-cols-[21rem_1fr]">
                {{-- Daftar --}}
                <div class="card order-2 flex min-h-0 flex-col overflow-hidden lg:order-1">
                    <div class="border-b border-line p-3">
                        <label for="cari-peta" class="sr-only">Cari tempat di peta</label>
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-xs text-muted"></i>
                            <input id="cari-peta" data-peta-cari type="search" placeholder="Cari tempat di peta…" class="input py-2 pl-8">
                        </div>
                        <p class="hint">{{ $tempatList->count() }} tempat dipetakan, diurutkan dari yang terdekat dengan UMS.</p>
                    </div>
                    <ul class="max-h-96 flex-1 divide-y divide-line/70 overflow-y-auto lg:max-h-none">
                        @foreach ($tempatList as $t)
                            @php $buka = $t->isBukaSekarang(); @endphp
                            <li>
                                <button type="button" data-peta-item="{{ $t->slug }}" data-nama="{{ $t->nama }} {{ $t->alamat }}"
                                    @class(['flex w-full items-center gap-3 p-3 text-left transition hover:bg-cream-deep', 'peta-item-aktif' => $fokus === $t->slug])>
                                    <span class="size-14 shrink-0 overflow-hidden rounded-xl bg-cream-deep">
                                        <img src="{{ $t->fotoUtama?->url ?? asset('images/placeholder.svg') }}" alt="" class="img-cover" loading="lazy">
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-sm font-medium">{{ $t->nama }}</span>
                                        <span class="mt-0.5 block text-xs text-muted">
                                            <i class="fa-solid fa-person-walking mr-0.5 text-primary/70"></i> {{ jarak_label($t->jarakKampusKm()) }} dari UMS
                                        </span>
                                        <span class="mt-1 flex items-center gap-2 text-xs">
                                            @if ($buka === true)<span class="font-medium text-success">Buka</span>@elseif ($buka === false)<span class="font-medium text-slate-500">Tutup</span>@endif
                                            @if ($t->menu_min_harga !== null)<span class="text-secondary">{{ rupiah($t->menu_min_harga) }}+</span>@endif
                                        </span>
                                    </span>
                                    <i class="fa-solid fa-location-crosshairs text-muted/60"></i>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                    <p data-peta-kosong class="hidden p-6 text-center text-sm text-muted">Tidak ada tempat yang cocok.</p>
                    @if ($belumDipetakan)
                        <p class="border-t border-line bg-cream px-3 py-2 text-xs text-muted">{{ $belumDipetakan }} tempat lain belum punya titik peta. Lihat di <a href="{{ route('home') }}" class="text-primary hover:underline">daftar</a>.</p>
                    @endif
                </div>

                {{-- Peta --}}
                <div class="relative isolate order-1 h-[62svh] overflow-hidden rounded-2xl ring-1 ring-line lg:order-2 lg:h-auto">
                    <div data-peta="{{ json_encode($config) }}" class="absolute inset-0" role="application" aria-label="Peta tempat makan sekitar UMS"></div>
                    <button type="button" data-peta-lokasi class="btn btn-outline absolute top-3 right-3 z-[1000] shadow-soft">
                        <i class="fa-solid fa-crosshairs"></i><span>Lokasi saya</span>
                    </button>
                </div>
            </div>
        @endif
    </section>
@endsection
