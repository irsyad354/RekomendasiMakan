@props(['status'])
@php
    $kelas = [
        'draft' => 'bg-cream-deep text-muted ring-line',
        'menunggu' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'terbit' => 'bg-success-soft text-success ring-success/20',
        'ditolak' => 'bg-danger-soft text-danger ring-danger/20',
        'disembunyikan' => 'bg-slate-100 text-slate-600 ring-slate-200',
        'disetujui' => 'bg-success-soft text-success ring-success/20',
        'ditarik' => 'bg-cream-deep text-muted ring-line',
    ][$status] ?? 'bg-cream-deep text-muted ring-line';
    $label = [
        'disetujui' => 'Disetujui', 'ditarik' => 'Ditarik',
    ][$status] ?? (\App\Models\TempatMakan::STATUS_LABEL[$status] ?? ucfirst($status));
@endphp
<span {{ $attributes->class(['inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset', $kelas]) }}>
    <span class="size-1.5 rounded-full bg-current"></span>{{ $label }}
</span>
