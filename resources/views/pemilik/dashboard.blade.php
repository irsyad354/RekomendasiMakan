@extends('layouts.app')

@section('title', 'Panel Pemilik Toko – JajanYuk')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <!-- Welcome Header -->
    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-8">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-orange-100 text-secondary flex items-center justify-center text-2xl font-bold">
                <i class="fa-solid fa-store"></i>
            </div>
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold uppercase tracking-wider mb-1">
                    Mitra Pemilik Toko
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-secondary">{{ $user->name }}</h1>
                <p class="text-xs text-gray-500 mt-0.5">Kontak Toko: {{ $user->email }} &bull; WA: {{ $user->no_telp }}</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="button" 
                    class="px-5 py-2.5 rounded-full bg-primary text-white text-xs font-bold shadow-sm opacity-90 cursor-not-allowed"
                    title="Fitur dikembangkan pada branch feature/tempat-makan">
                <i class="fa-solid fa-plus mr-1"></i> Tambah Tempat Makan
            </button>
        </div>
    </div>

    <!-- Info Pembagian Branch / Task -->
    <div class="p-5 rounded-3xl bg-accent/40 border border-amber-300 text-xs text-amber-950 mb-8 space-y-2">
        <div class="font-bold text-secondary flex items-center gap-2">
            <i class="fa-solid fa-code-branch text-primary"></i>
            <span>Fondasi Siap – Pembagian Pengembangan Fitur Pemilik Toko:</span>
        </div>
        <ul class="list-disc list-inside space-y-1 text-gray-700 ml-2">
            <li><strong>Branch <code>feature/tempat-makan</code></strong>: Form pendaftaran tempat makan, upload foto galeri, edit deskripsi, alamat, dan link Google Maps.</li>
            <li><strong>Branch <code>feature/menu-rating</code></strong>: Manajemen menu & harga (perubahan menu tempat yang sudah terbit langsung tampil tanpa persetujuan admin), kategori makanan.</li>
            <li><strong>Branch <code>feature/jam-pengajuan</code></strong>: Pengaturan jam operasional per-hari & pengajuan tempat makan baru ke admin (serta pengajuan ulang jika ditolak).</li>
        </ul>
    </div>

    <!-- Daftar Tempat Makan Pemilik -->
    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-secondary">Daftar Tempat Makan Milik Anda</h2>
                <p class="text-xs text-gray-500 mt-1">Kelola status publikasi dan menu makanan Anda</p>
            </div>
            <span class="text-xs font-bold px-3 py-1 rounded-full bg-accent text-secondary">
                {{ $tempatMakanList->count() }} Terdaftar
            </span>
        </div>

        @if($tempatMakanList->isEmpty())
            <div class="text-center py-12 text-gray-500">
                <div class="w-12 h-12 rounded-xl bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-3 text-lg">
                    <i class="fa-solid fa-utensils"></i>
                </div>
                <p class="text-sm font-medium">Anda belum mendaftarkan tempat makan.</p>
                <p class="text-xs text-gray-400 mt-1">Gunakan branch fitur tempat makan untuk menambahkan data tempat makan pertama Anda.</p>
            </div>
        @else
            <div class="divide-y divide-accent/60">
                @foreach($tempatMakanList as $tempat)
                    <div class="py-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <h3 class="text-lg font-bold text-secondary">{{ $tempat->nama }}</h3>
                                @if($tempat->status_publikasi === 'terbit')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        Terbit (Publik)
                                    </span>
                                @elseif($tempat->status_publikasi === 'menunggu_verifikasi')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                        Menunggu Verifikasi Admin
                                    </span>
                                @elseif($tempat->status_publikasi === 'ditolak')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-800">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-700">
                                        Draft
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500 max-w-xl">{{ $tempat->alamat }}</p>
                            <div class="flex items-center gap-4 text-xs text-gray-600 pt-2">
                                <span><i class="fa-solid fa-utensils text-primary mr-1"></i> {{ $tempat->menu->count() }} Menu</span>
                                <span><i class="fa-regular fa-clock text-primary mr-1"></i> {{ $tempat->jamBuka->count() }} Hari Buka</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('tempat-makan.detail', $tempat->slug) }}" 
                               class="px-4 py-2 rounded-xl bg-accent hover:bg-amber-200 text-secondary text-xs font-semibold transition">
                                <i class="fa-solid fa-eye mr-1"></i> Pratinjau
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
