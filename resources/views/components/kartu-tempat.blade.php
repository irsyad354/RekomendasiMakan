@props(['tempat', 'query' => []])
@php
    $buka = $tempat->isBukaSekarang();
    $kategori = $tempat->menu->pluck('kategori.nama')->filter()->unique()->take(3);
    $min = $tempat->menu_min_harga;
    $max = $tempat->menu_max_harga;
@endphp
<article class="group card relative flex flex-col overflow-hidden transition duration-200 hover:-translate-y-0.5 hover:shadow-lift">
    <div class="relative aspect-[4/3] overflow-hidden bg-cream-deep">
        <img src="{{ $tempat->fotoUtama?->url ?? asset('images/placeholder.svg') }}" alt="Foto {{ $tempat->nama }}" loading="lazy"
            class="img-cover transition duration-500 group-hover:scale-[1.03]">
        <x-status-buka :buka="$buka" class="absolute top-3 left-3 shadow-sm" />
    </div>
    <div class="flex flex-1 flex-col p-4">
        <div class="flex items-start justify-between gap-3">
            <h3 class="text-base leading-snug font-semibold">
                <a href="{{ route('tempat.show', [$tempat->slug, ...$query]) }}" class="after:absolute after:inset-0 focus:outline-none">{{ $tempat->nama }}</a>
            </h3>
            <x-bintang :nilai="$tempat->ratings_avg_rating" :jumlah="(int) $tempat->ratings_count" class="shrink-0 pt-0.5" />
        </div>
        <p class="mt-1 line-clamp-1 text-xs text-muted"><i class="fa-solid fa-location-dot mr-1 text-primary/70"></i>{{ $tempat->alamat }}</p>
        <div class="mt-3 flex flex-wrap gap-1.5">
            @foreach ($kategori as $k)
                <span class="rounded-full bg-cream-deep px-2 py-0.5 text-[11px] text-muted">{{ $k }}</span>
            @endforeach
        </div>
        <div class="mt-auto flex items-end justify-between pt-4">
            <div>
                <p class="text-[11px] text-muted">Kisaran harga</p>
                <p class="text-sm font-semibold text-secondary">
                    @if ($min === null)
                        –
                    @elseif ($min == $max)
                        {{ rupiah($min) }}
                    @else
                        {{ rupiah($min) }} – {{ rupiah($max) }}
                    @endif
                </p>
            </div>
            <span class="grid size-8 place-items-center rounded-full bg-primary-soft text-xs text-primary-dark transition group-hover:bg-primary group-hover:text-white">
                <i class="fa-solid fa-arrow-right"></i>
            </span>
        </div>
    </div>
</article>
