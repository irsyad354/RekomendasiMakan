@extends('layouts.panel')

@section('title', 'Tempat makan')
@section('heading', 'Tempat makan')
@section('subheading', 'Semua tempat dari pemilik toko dan data awal admin.')
@section('actions')
    <a href="{{ route('kelola.tempat.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Input tempat baru</a>
@endsection

@section('content')
    @php
        $tab = ['' => 'Semua'] + \App\Models\TempatMakan::STATUS_LABEL + ['tanpa-pemilik' => 'Tanpa pemilik'];
    @endphp
    <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div class="-mx-4 flex gap-1.5 overflow-x-auto px-4 pb-1 md:mx-0 md:px-0">
            @foreach ($tab as $kode => $label)
                <a href="{{ route('admin.tempat.index', array_filter(['status' => $kode, 'q' => $q])) }}"
                    @class(['chip shrink-0 py-1.5 text-xs', 'chip-active' => (string) $status === (string) $kode])>
                    {{ $label }}
                    @if (isset($hitung[$kode]))<span class="text-muted">{{ $hitung[$kode] }}</span>@endif
                </a>
            @endforeach
        </div>
        <form method="GET" class="relative md:w-64">
            <input type="hidden" name="status" value="{{ $status }}">
            <i class="fa-solid fa-magnifying-glass absolute top-1/2 left-3 -translate-y-1/2 text-xs text-muted"></i>
            <input name="q" value="{{ $q }}" placeholder="Cari nama atau alamat" class="input py-2 pl-8">
        </form>
    </div>

    @if ($tempatList->isEmpty())
        <x-empty-state icon="fa-store" judul="Tidak ada tempat">Tidak ada tempat yang cocok dengan filter ini.</x-empty-state>
    @else
        <div class="card table-wrap">
            <table class="tabel">
                <thead><tr><th>Tempat</th><th>Pemilik</th><th>Status</th><th class="text-right">Menu</th><th><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($tempatList as $t)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="size-11 shrink-0 overflow-hidden rounded-lg bg-cream-deep"><img src="{{ $t->fotoUtama?->url ?? asset('images/placeholder.svg') }}" alt="" class="img-cover"></div>
                                    <div class="min-w-0">
                                        <a href="{{ route('kelola.tempat.edit', $t) }}" class="font-medium hover:text-primary">{{ $t->nama }}</a>
                                        <p class="max-w-xs truncate text-xs text-muted">{{ $t->alamat ?: 'Alamat belum diisi' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted">{{ $t->pemilik?->name ?? '—' }}</td>
                            <td><x-badge-status :status="$t->status" /></td>
                            <td class="text-right tabular-nums">{{ $t->menu_count }}</td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('kelola.tempat.edit', $t) }}" class="btn btn-outline btn-sm">Kelola</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $tempatList->links() }}</div>
    @endif
@endsection
