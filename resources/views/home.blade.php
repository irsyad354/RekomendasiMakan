@extends('layouts.app')

@section('content')
    {{-- Hero + pencarian --}}
    <section class="mx-auto max-w-6xl px-4 pt-8 sm:px-6 sm:pt-12">
        <div class="grid items-center gap-8 lg:grid-cols-[1.1fr_1fr] lg:gap-12">
            <div>
                <p class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1 text-xs font-medium text-secondary ring-1 ring-line">
                    <i class="fa-solid fa-location-dot text-primary"></i> Radius 3 km dari kampus UMS
                </p>
                <h1 class="mt-4 text-3xl leading-tight font-semibold tracking-tight text-balance sm:text-5xl sm:leading-[1.1]">
                    Temukan Makanan Favoritmu, <span class="text-primary">Yuk!</span>
                </h1>
                <p class="mt-4 max-w-lg text-base text-muted">
                    Lihat menu, harga, jam buka, dan lokasi warung di sekitar Pabelan, Gonilan, dan Kartasura dalam satu tempat. Tidak perlu login.
                </p>

                <form method="GET" action="{{ route('home') }}" role="search" class="mt-6 flex gap-2 rounded-2xl border border-line bg-white p-2 shadow-soft">
                    @foreach ($filter['kategori'] as $k)
                        <input type="hidden" name="kategori[]" value="{{ $k }}">
                    @endforeach
                    @if ($filter['min'] !== null) <input type="hidden" name="min" value="{{ $filter['min'] }}"> @endif
                    @if ($filter['max'] !== null) <input type="hidden" name="max" value="{{ $filter['max'] }}"> @endif
                    <label for="q" class="sr-only">Cari makanan atau tempat</label>
                    <div class="relative flex-1">
                        <i class="fa-solid fa-magnifying-glass pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-muted/70"></i>
                        <input id="q" name="q" value="{{ $filter['q'] }}" type="search" maxlength="100"
                            placeholder="Cari ayam geprek, mie ayam, atau nama warung…"
                            class="h-12 w-full rounded-xl bg-transparent pr-3 pl-10 text-sm placeholder:text-muted/60 focus:outline-none">
                    </div>
                    <button class="btn btn-primary h-12 px-5">Cari</button>
                </form>

                <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-muted">
                    <span>Populer:</span>
                    @foreach (['Ayam geprek', 'Mie ayam', 'Es teh', 'Nasi'] as $pop)
                        <a href="{{ route('home', ['q' => $pop]) }}" class="rounded-full bg-white px-2.5 py-1 ring-1 ring-line hover:text-primary hover:ring-primary/40">{{ $pop }}</a>
                    @endforeach
                </div>
            </div>

            <div class="relative hidden sm:block">
                <div class="aspect-[4/3] overflow-hidden rounded-[1.75rem] bg-cream-deep shadow-lift ring-1 ring-line">
                    <img src="{{ asset('images/hero.webp') }}" alt="Hidangan ayam geprek, sayur, dan es teh di meja warung" class="img-cover">
                </div>
                <div class="absolute -bottom-5 left-6 flex items-center gap-3 rounded-2xl bg-white px-4 py-3 shadow-lift ring-1 ring-line">
                    <span class="grid size-10 place-items-center rounded-xl bg-primary-soft text-primary"><i class="fa-solid fa-wallet"></i></span>
                    <div>
                        <p class="text-[11px] text-muted">Harga jelas sebelum berangkat</p>
                        <p class="text-sm font-semibold">Mulai dari {{ rupiah(\App\Models\Menu::whereHas('tempatMakan', fn ($q) => $q->terbit())->min('harga') ?? 0) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Filter --}}
    <section id="hasil" class="mx-auto mt-12 max-w-6xl px-4 sm:mt-16 sm:px-6">
        <form method="GET" action="{{ route('home') }}#hasil" class="card p-4 sm:p-5">
            <input type="hidden" name="q" value="{{ $filter['q'] }}">

            <div class="flex items-center justify-between gap-3">
                <h2 class="text-sm font-semibold">Saring hasil</h2>
                <button type="button" class="btn btn-ghost btn-sm sm:hidden" data-toggle="#panel-filter" aria-controls="panel-filter" aria-expanded="{{ $errors->any() || $adaFilter ? 'true' : 'false' }}">
                    <i class="fa-solid fa-sliders"></i> Filter
                </button>
            </div>

            <div id="panel-filter" @class(['mt-4 space-y-5 sm:block', 'hidden' => ! ($errors->any() || $adaFilter)])>
                <fieldset>
                    <legend class="mb-2 text-xs font-medium text-muted uppercase tracking-wide">Kategori</legend>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($kategoriList as $k)
                            <label>
                                <input type="checkbox" name="kategori[]" value="{{ $k->slug }}" class="peer sr-only" @checked(in_array($k->slug, $filter['kategori'], true))>
                                <span class="chip">{{ $k->nama }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div class="grid gap-4 sm:grid-cols-[1fr_1fr_1fr_auto] sm:items-start">
                    <div>
                        <label for="min" class="label">Harga min (Rp)</label>
                        <input id="min" name="min" inputmode="numeric" value="{{ request('min') }}" placeholder="0" @class(['input', 'input-error' => $errors->has('min')])>
                        <x-field-error name="min" />
                    </div>
                    <div>
                        <label for="max" class="label">Harga maks (Rp)</label>
                        <input id="max" name="max" inputmode="numeric" value="{{ request('max') }}" placeholder="25000" @class(['input', 'input-error' => $errors->has('max')])>
                        <x-field-error name="max" />
                    </div>
                    <div>
                        <label for="urut" class="label">Urutkan</label>
                        <select id="urut" name="urut" class="input">
                            @foreach ($urutanList as $val => $lbl)
                                <option value="{{ $val }}" @selected($filter['urut'] === $val)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-2 sm:pt-[1.625rem]">
                        <button class="btn btn-primary flex-1 sm:flex-none">Terapkan</button>
                        <a href="{{ route('home') }}#hasil" class="btn btn-outline">Reset</a>
                    </div>
                </div>
                <p class="hint -mt-2">Harga dibandingkan per menu: tempat tampil jika ada menu yang masuk anggaranmu.</p>
            </div>
        </form>

        {{-- Hasil --}}
        <div class="mt-8 flex flex-wrap items-baseline justify-between gap-2">
            <h2 class="text-xl font-semibold tracking-tight">
                @if ($filter['q'] !== '')
                    Hasil untuk “{{ $filter['q'] }}”
                @elseif ($adaFilter)
                    Hasil penyaringan
                @else
                    Tempat makan di sekitar UMS
                @endif
            </h2>
            <p class="text-sm text-muted">{{ $tempatList->total() }} tempat ditemukan</p>
        </div>

        @if ($tempatList->isEmpty())
            @if ($adaFilter)
                <x-empty-state icon="fa-magnifying-glass" judul="Tidak ada hasil" class="mt-5">
                    Belum ada tempat yang cocok dengan pencarian atau filter ini. Coba kata kunci lain atau longgarkan rentang harga.
                    <x-slot:aksi>
                        <a href="{{ route('home') }}#hasil" class="btn btn-primary"><i class="fa-solid fa-rotate-left"></i> Reset pencarian & filter</a>
                    </x-slot:aksi>
                </x-empty-state>
            @else
                <x-empty-state icon="fa-store" judul="Belum ada tempat yang terbit" class="mt-5">
                    Data tempat makan sedang disiapkan. Pemilik warung bisa mendaftarkan tempatnya sekarang.
                    <x-slot:aksi>
                        <a href="{{ route('auth.pemilik.register') }}" class="btn btn-primary">Daftarkan warung</a>
                    </x-slot:aksi>
                </x-empty-state>
            @endif
        @else
            <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($tempatList as $tempat)
                    <x-kartu-tempat :tempat="$tempat" :query="$filterQuery" />
                @endforeach
            </div>
            <div class="mt-8">{{ $tempatList->fragment('hasil')->links() }}</div>
        @endif
    </section>

    {{-- Ajakan pemilik --}}
    <section class="mx-auto mt-16 max-w-6xl px-4 sm:px-6">
        <div class="relative overflow-hidden rounded-[1.75rem] bg-secondary px-6 py-10 text-white sm:px-10">
            <div class="absolute -top-16 -right-10 size-56 rounded-full bg-primary/40 blur-2xl"></div>
            <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold sm:text-2xl">Punya warung di sekitar UMS?</h2>
                    <p class="mt-2 max-w-lg text-sm text-white/80">Daftarkan gratis, isi menu dan harga sendiri, lalu biarkan mahasiswa menemukan warung Anda.</p>
                </div>
                <a href="{{ route('auth.pemilik.register') }}" class="btn shrink-0 bg-white text-secondary hover:bg-cream">Daftarkan warung <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </section>
@endsection
