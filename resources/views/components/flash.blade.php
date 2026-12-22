@php
    $gaya = [
        'success' => ['fa-circle-check', 'border-success/20 bg-success-soft text-success'],
        'error' => ['fa-circle-exclamation', 'border-danger/20 bg-danger-soft text-danger'],
        'warning' => ['fa-triangle-exclamation', 'border-primary/25 bg-primary-soft text-primary-dark'],
        'info' => ['fa-circle-info', 'border-line bg-white text-ink'],
    ];
@endphp
@foreach ($gaya as $kunci => [$icon, $kelas])
    @if (session($kunci))
        <div data-flash role="{{ $kunci === 'error' ? 'alert' : 'status' }}" {{ $attributes->class(['flex items-start gap-3 rounded-xl border px-4 py-3 text-sm', $kelas]) }}>
            <i class="fa-solid {{ $icon }} mt-0.5"></i>
            <p class="flex-1">{{ session($kunci) }}</p>
            <button type="button" data-dismiss class="opacity-60 hover:opacity-100" aria-label="Tutup"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif
@endforeach
