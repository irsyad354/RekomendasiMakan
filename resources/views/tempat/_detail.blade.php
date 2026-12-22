{{-- Tampilan detail tempat. Dipakai halaman publik dan pratinjau pengajuan admin (FR-11.2). --}}
@php
    $buka = $tempat->isBukaSekarang();
    $hariIni = \App\Support\JamOperasional::indeksHari(now('Asia/Jakarta'));
    $fotoTempat = $tempat->fotoTempat->where('jenis', 'tempat')->values();
    $fotoMakanan = $tempat->fotoTempat->where('jenis', 'makanan')->values();
    $galeri = $fotoTempat->concat($fotoMakanan)->values();
    $customer = auth()->user()?->isCustomer();
    $adaCocok = ! empty($menuCocok);
@endphp

<div class="mx-auto max-w-6xl px-4 py-5 sm:px-6">
    {{-- Galeri --}}
    <div class="grid gap-2 overflow-hidden rounded-[1.5rem] sm:grid-cols-4 sm:grid-rows-2 sm:h-[26rem]">
        @forelse ($galeri->take(5) as $i => $foto)
            <div @class([
                'relative overflow-hidden bg-cream-deep',
                'aspect-[4/3] sm:aspect-auto sm:col-span-2 sm:row-span-2' => $i === 0,
                'hidden sm:block' => $i > 0,
            ])>
                <img src="{{ $foto->url }}" alt="Foto {{ $foto->jenis }} {{ $tempat->nama }}" class="img-cover" @if($i > 0) loading="lazy" @endif>
                @if ($i === 4 && $galeri->count() > 5)
                    <span class="absolute inset-0 grid place-items-center bg-ink/40 text-sm font-medium text-white">+{{ $galeri->count() - 5 }} foto</span>
                @endif
            </div>
        @empty
            <div class="aspect-[16/7] bg-cream-deep sm:col-span-4 sm:row-span-2 sm:aspect-auto">
                <img src="{{ asset('images/placeholder.svg') }}" alt="" class="img-cover">
            </div>
        @endforelse
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_20rem]">
        <div class="min-w-0">
            {{-- Judul --}}
            <div class="flex flex-wrap items-center gap-2">
                <x-status-buka :buka="$buka" />
                @if ($hargaMin !== null)
                    <span class="rounded-full bg-white px-2.5 py-1 text-xs font-medium text-secondary ring-1 ring-line">
                        {{ rupiah($hargaMin) }}{{ $hargaMax != $hargaMin ? ' – '.rupiah($hargaMax) : '' }}
                    </span>
                @endif
            </div>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight text-balance">{{ $tempat->nama }}</h1>
            <p class="mt-2 flex items-start gap-2 text-sm text-muted"><i class="fa-solid fa-location-dot mt-0.5 text-primary"></i>{{ $tempat->alamat ?: 'Alamat belum diisi' }}</p>
            @if ($tempat->deskripsi)
                <p class="mt-4 max-w-2xl leading-relaxed whitespace-pre-line">{{ $tempat->deskripsi }}</p>
            @endif

            {{-- Menu --}}
            <section id="menu" class="mt-10">
                <div class="flex flex-wrap items-end justify-between gap-2">
                    <h2 class="text-xl font-semibold tracking-tight">Menu & harga</h2>
                    @if ($tempat->menu_diperbarui_pada)
                        <p class="text-xs text-muted"><i class="fa-regular fa-clock mr-1"></i>Menu diperbarui {{ $tempat->menu_diperbarui_pada->translatedFormat('j F Y') }}</p>
                    @endif
                </div>

                @if ($adaCocok)
                    <p class="mt-3 rounded-xl bg-primary-soft px-3.5 py-2.5 text-sm text-primary-dark">
                        <i class="fa-solid fa-filter mr-1"></i> {{ count($menuCocok) }} menu cocok dengan filter pencarianmu ditandai di bawah.
                    </p>
                @endif

                @if (! $preview && ! $customer && $jumlahMenu)
                    <p class="mt-3 text-sm text-muted">
                        <a href="{{ route('auth.customer.login', ['kembali' => '/tempat/'.$tempat->slug]) }}" class="font-medium text-primary hover:underline">Masuk sebagai customer</a> untuk memberi rating menu.
                    </p>
                @endif

                @forelse ($menuPerKategori as $namaKategori => $daftar)
                    <div class="mt-6">
                        <h3 class="mb-3 text-xs font-semibold tracking-wide text-muted uppercase">{{ $namaKategori }}</h3>
                        <ul class="divide-y divide-line/70 overflow-hidden rounded-2xl border border-line bg-white">
                            @foreach ($daftar as $menu)
                                @php $cocok = isset($menuCocok[$menu->id]); @endphp
                                <li @class(['flex gap-4 p-4', 'bg-primary-soft/50' => $cocok])>
                                    <div class="size-16 shrink-0 overflow-hidden rounded-xl bg-cream-deep sm:size-20">
                                        <img src="{{ $menu->foto_url ?? asset('images/placeholder.svg') }}" alt="{{ $menu->nama_menu }}" class="img-cover" loading="lazy">
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <p class="font-medium">
                                                    {{ $menu->nama_menu }}
                                                    @if ($cocok)
                                                        <span class="ml-1 rounded-full bg-primary px-2 py-0.5 align-middle text-[10px] font-semibold text-white">Cocok</span>
                                                    @endif
                                                    @unless ($menu->is_tersedia)
                                                        <span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 align-middle text-[10px] font-medium text-slate-600">Habis</span>
                                                    @endunless
                                                </p>
                                                @if ($menu->deskripsi)
                                                    <p class="mt-0.5 line-clamp-2 text-sm text-muted">{{ $menu->deskripsi }}</p>
                                                @endif
                                            </div>
                                            <p class="shrink-0 font-semibold text-secondary">{{ rupiah($menu->harga) }}</p>
                                        </div>
                                        <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-2">
                                            <x-bintang :nilai="$menu->ratings_avg_rating" :jumlah="(int) $menu->ratings_count" />
                                            @if (! $preview && $customer)
                                                @php $nilaiSaya = $ratingSaya[$menu->id] ?? null; @endphp
                                                <form method="POST" action="{{ route('rating.store', $menu) }}" class="flex items-center gap-0.5" aria-label="Beri rating {{ $menu->nama_menu }}">
                                                    @csrf
                                                    <span class="mr-1 text-xs text-muted">{{ $nilaiSaya ? 'Rating kamu:' : 'Beri rating:' }}</span>
                                                    @for ($n = 1; $n <= 5; $n++)
                                                        <button name="rating" value="{{ $n }}" title="{{ $n }} bintang"
                                                            @class(['p-0.5 text-sm transition hover:scale-110', 'text-amber-400' => $nilaiSaya && $n <= $nilaiSaya, 'text-line hover:text-amber-300' => ! $nilaiSaya || $n > $nilaiSaya])>
                                                            <i class="fa-solid fa-star"></i><span class="sr-only">{{ $n }} bintang</span>
                                                        </button>
                                                    @endfor
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @empty
                    <p class="mt-4 text-sm text-muted">Belum ada menu.</p>
                @endforelse
            </section>
        </div>

        {{-- Sidebar info --}}
        <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
            <div class="card p-5">
                @if ($dataPeta)
                    <div data-peta="{{ json_encode($dataPeta) }}" class="h-52 overflow-hidden rounded-xl ring-1 ring-line" role="application" aria-label="Peta lokasi {{ $tempat->nama }}"></div>
                    <p class="mt-2 text-xs text-muted"><i class="fa-solid fa-person-walking mr-1 text-primary/70"></i>{{ jarak_label($tempat->jarakKampusKm()) }} dari kampus UMS</p>
                    @unless ($preview)
                        <a href="{{ route('peta', ['tempat' => $tempat->slug]) }}" class="btn btn-primary mt-3 w-full py-3">
                            <i class="fa-solid fa-map-location-dot"></i> Buka di Peta JajanYuk
                        </a>
                    @endunless
                    <a href="{{ $tempat->maps_url }}" target="_blank" rel="noopener" class="btn btn-outline mt-2 w-full">
                        <i class="fa-brands fa-google"></i> Buka di Google Maps
                    </a>
                @else
                    <a href="{{ $tempat->maps_url }}" target="_blank" rel="noopener" class="btn btn-primary w-full py-3">
                        <i class="fa-solid fa-map-location-dot"></i> Buka di Google Maps
                    </a>
                @endif
                @if ($tempat->whatsapp_url)
                    <a href="{{ $tempat->whatsapp_url }}" target="_blank" rel="noopener" class="btn btn-outline mt-2 w-full">
                        <i class="fa-brands fa-whatsapp text-success"></i> Hubungi via WhatsApp
                    </a>
                @endif
            </div>

            <div class="card p-5">
                <h2 class="flex items-center gap-2 text-sm font-semibold"><i class="fa-regular fa-clock text-primary"></i> Jam buka</h2>
                <dl class="mt-3 space-y-1 text-sm">
                    @foreach ($tempat->jamBuka as $jam)
                        <div @class(['flex justify-between rounded-lg px-2.5 py-1.5', 'bg-primary-soft font-medium text-primary-dark' => $jam->hari === $hariIni])>
                            <dt>{{ $jam->nama_hari }}{{ $jam->hari === $hariIni ? ' (hari ini)' : '' }}</dt>
                            <dd @class(['text-muted' => $jam->tutup_seharian && $jam->hari !== $hariIni])>{{ $jam->label }}</dd>
                        </div>
                    @endforeach
                </dl>
                <p class="hint mt-3">Waktu dalam WIB.</p>
            </div>
        </aside>
    </div>
</div>
