@props(['icon' => 'fa-bowl-rice', 'judul'])
<div {{ $attributes->class('card flex flex-col items-center px-6 py-14 text-center') }}>
    <div class="grid size-14 place-items-center rounded-2xl bg-primary-soft text-xl text-primary">
        <i class="fa-solid {{ $icon }}"></i>
    </div>
    <h3 class="mt-4 text-base font-semibold">{{ $judul }}</h3>
    <div class="mt-1.5 max-w-md text-sm text-muted">{{ $slot }}</div>
    @isset($aksi)
        <div class="mt-5 flex flex-wrap justify-center gap-2">{{ $aksi }}</div>
    @endisset
</div>
