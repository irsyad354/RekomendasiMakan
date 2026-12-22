@extends('layouts.panel')

@section('title', 'Pengajuan')
@section('heading', 'Pengajuan')
@section('subheading', 'Periksa data dari pemilik toko sebelum tayang. Diurutkan dari yang paling lama menunggu.')

@section('content')
    <div class="mb-4 flex gap-1 rounded-xl bg-cream-deep p-1 text-sm sm:inline-flex">
        <a href="{{ route('admin.pengajuan.index') }}" @class(['flex-1 rounded-lg px-4 py-2 text-center', 'bg-white font-medium shadow-sm' => $tab === 'menunggu', 'text-muted' => $tab !== 'menunggu'])>Menunggu ({{ $jumlahMenunggu }})</a>
        <a href="{{ route('admin.pengajuan.index', ['tab' => 'riwayat']) }}" @class(['flex-1 rounded-lg px-4 py-2 text-center', 'bg-white font-medium shadow-sm' => $tab === 'riwayat', 'text-muted' => $tab !== 'riwayat'])>Riwayat</a>
    </div>

    @if ($pengajuanList->isEmpty())
        <x-empty-state icon="fa-inbox" :judul="$tab === 'menunggu' ? 'Semua pengajuan sudah diproses' : 'Belum ada riwayat'">
            {{ $tab === 'menunggu' ? 'Pengajuan baru dari pemilik toko akan muncul di sini.' : 'Keputusan pengajuan akan tercatat di sini.' }}
        </x-empty-state>
    @else
        <div class="card table-wrap">
            <table class="tabel">
                <thead>
                    <tr>
                        <th>Tempat</th><th>Pemilik</th><th>Diajukan</th>
                        @if ($tab === 'riwayat')<th>Keputusan</th>@endif
                        <th><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengajuanList as $p)
                        <tr>
                            <td class="font-medium">{{ $p->tempatMakan?->nama ?? '(dihapus)' }}</td>
                            <td class="text-muted">{{ $p->pengaju?->name ?? '-' }}</td>
                            <td class="whitespace-nowrap text-muted">{{ $p->created_at->translatedFormat('j M Y, H:i') }}<br><span class="text-xs">{{ $p->created_at->diffForHumans() }}</span></td>
                            @if ($tab === 'riwayat')
                                <td>
                                    <x-badge-status :status="$p->status" />
                                    @if ($p->pemeriksa)<p class="mt-1 text-xs text-muted">{{ $p->pemeriksa->name }}</p>@endif
                                </td>
                            @endif
                            <td class="text-right">
                                <a href="{{ route('admin.pengajuan.show', $p) }}" class="btn btn-sm {{ $tab === 'menunggu' ? 'btn-primary' : 'btn-outline' }}">{{ $tab === 'menunggu' ? 'Periksa' : 'Lihat' }}</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $pengajuanList->links() }}</div>
    @endif
@endsection
