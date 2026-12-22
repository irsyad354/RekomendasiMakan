@props(['nilai' => 0, 'jumlah' => null])
@php $nilai = round((float) $nilai, 1); @endphp
<span {{ $attributes->class('inline-flex items-center gap-1 text-xs') }}>
    @if ($jumlah === 0 || ($jumlah === null && ! $nilai))
        <span class="text-muted">Belum ada rating</span>
    @else
        <i class="fa-solid fa-star text-amber-400"></i>
        <span class="font-semibold text-ink">{{ number_format($nilai, 1, ',', '.') }}</span>
        @if ($jumlah !== null)
            <span class="text-muted">({{ $jumlah }})</span>
        @endif
    @endif
</span>
