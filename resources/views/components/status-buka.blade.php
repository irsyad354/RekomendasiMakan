@props(['buka'])
@if ($buka === true)
    <span {{ $attributes->class('inline-flex items-center gap-1.5 rounded-full bg-success-soft px-2.5 py-1 text-xs font-medium text-success') }}>
        <span class="size-2 rounded-full bg-success"></span>
        Buka sekarang
    </span>
@elseif ($buka === false)
    <span {{ $attributes->class('inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600') }}>
        <span class="size-2 rounded-full bg-slate-400"></span> Tutup
    </span>
@endif
