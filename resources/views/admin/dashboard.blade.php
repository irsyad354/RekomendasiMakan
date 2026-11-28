@extends('layouts.app')

@section('title', 'Panel Administrator – JajanYuk')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <!-- Welcome Header -->
    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-8">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-gray-900 text-white flex items-center justify-center text-2xl font-bold">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-red-100 text-red-800 text-[11px] font-bold uppercase tracking-wider mb-1">
                    Super Administrator
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-secondary">{{ Auth::user()->name }}</h1>
                <p class="text-xs text-gray-500 mt-0.5">Sistem Pengelola Rekomendasi Tempat Makan Sekitar UMS</p>
            </div>
        </div>

        <div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gray-900 hover:bg-black text-white text-xs font-bold transition shadow-sm">
                <i class="fa-solid fa-globe"></i> Buka Website Publik
            </a>
        </div>
    </div>

    <!-- Statistik Overview -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="p-5 rounded-3xl bg-white border border-accent shadow-sm">
            <div class="text-xs text-gray-500 font-medium">Total Tempat Makan</div>
            <div class="text-3xl font-black text-secondary mt-1">{{ $stats['total_tempat_makan'] }}</div>
            <div class="text-[11px] text-amber-700 mt-1">{{ $stats['tempat_menunggu_verifikasi'] }} menunggu verifikasi</div>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-accent shadow-sm">
            <div class="text-xs text-gray-500 font-medium">Menu Terdaftar</div>
            <div class="text-3xl font-black text-primary mt-1">{{ $stats['total_menu'] }}</div>
            <div class="text-[11px] text-gray-500 mt-1">Dalam {{ $stats['total_kategori'] }} kategori makanan</div>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-accent shadow-sm">
            <div class="text-xs text-gray-500 font-medium">Mitra Pemilik Toko</div>
            <div class="text-3xl font-black text-secondary mt-1">{{ $stats['total_pemilik'] }}</div>
            <div class="text-[11px] text-gray-500 mt-1">Pemilik warung terdaftar</div>
        </div>

        <div class="p-5 rounded-3xl bg-white border border-accent shadow-sm">
            <div class="text-xs text-gray-500 font-medium">Customer Mahasiswa</div>
            <div class="text-3xl font-black text-emerald-700 mt-1">{{ $stats['total_customer'] }}</div>
            <div class="text-[11px] text-gray-500 mt-1">Pemberi ulasan menu</div>
        </div>
    </div>

    <!-- Roadmap Integrasi Modul Anggota Kelompok -->
    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm mb-8">
        <h2 class="text-lg font-bold text-secondary mb-3 flex items-center gap-2">
            <i class="fa-solid fa-code-fork text-primary"></i>
            <span>Struktur Modul Pengembangan Kelompok:</span>
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            <div class="p-4 rounded-2xl bg-bglight border border-accent">
                <div class="font-bold text-secondary text-sm mb-1">Anggota 1: Modul Tempat Makan</div>
                <div class="text-[11px] text-primary font-semibold mb-2">Branch: <code>feature/tempat-makan</code></div>
                <p class="text-gray-600">CRUD tempat makan, upload foto galeri tempat, alamat & link Google Maps, deskripsi toko.</p>
            </div>

            <div class="p-4 rounded-2xl bg-bglight border border-accent">
                <div class="font-bold text-secondary text-sm mb-1">Anggota 2: Modul Menu & Rating</div>
                <div class="text-[11px] text-primary font-semibold mb-2">Branch: <code>feature/menu-rating</code></div>
                <p class="text-gray-600">CRUD menu makanan, kategori makanan, update harga langsung tampil, logika rating menu (1-5).</p>
            </div>

            <div class="p-4 rounded-2xl bg-bglight border border-accent">
                <div class="font-bold text-secondary text-sm mb-1">Anggota 3: Modul Jam & Pengajuan</div>
                <div class="text-[11px] text-primary font-semibold mb-2">Branch: <code>feature/jam-pengajuan</code></div>
                <p class="text-gray-600">CRUD jam operasional buka/tutup/libur, alur verifikasi pengajuan admin, tolak & catatan alasan.</p>
            </div>
        </div>
    </div>

    <!-- Riwayat Pengajuan Tempat Makan -->
    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-secondary">Pengajuan Tempat Makan Terbaru</h3>
                <p class="text-xs text-gray-500">Antrean pengajuan tempat makan baru dari pemilik toko</p>
            </div>
        </div>

        @if($pengajuanTerbaru->isEmpty())
            <div class="text-center py-8 text-xs text-gray-500">
                <i class="fa-regular fa-folder-open text-2xl text-gray-400 mb-2 block"></i>
                Belum ada data pengajuan baru dalam antrean.
            </div>
        @else
            <div class="divide-y divide-accent/60">
                @foreach($pengajuanTerbaru as $pengajuan)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div>
                            <span class="font-bold text-secondary">{{ $pengajuan->tempatMakan->nama ?? '-' }}</span>
                            <span class="text-gray-500 text-[11px]">oleh {{ $pengajuan->user->name ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                {{ ucfirst($pengajuan->status) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
