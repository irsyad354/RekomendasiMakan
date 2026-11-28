@extends('layouts.app')

@section('title', 'Dashboard Customer – JajanYuk')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <!-- Welcome Header -->
    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-8">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-amber-100 text-primary flex items-center justify-center text-2xl font-bold">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold uppercase tracking-wider mb-1">
                    Customer Terverifikasi
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-secondary">{{ $user->name }}</h1>
                <p class="text-xs text-gray-500 mt-0.5">Email: {{ $user->email }} @if($user->no_telp) &bull; No: {{ $user->no_telp }} @endif</p>
            </div>
        </div>

        <div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary hover:bg-primary-dark text-white text-xs font-bold transition shadow-sm">
                <i class="fa-solid fa-magnifying-glass"></i> Jelajah Makanan UMS
            </a>
        </div>
    </div>

    <!-- Info Modul Selanjutnya -->
    <div class="p-4 rounded-2xl bg-accent/50 border border-amber-300 text-xs text-amber-950 mb-8 flex items-start gap-3">
        <i class="fa-solid fa-code-branch text-primary text-base mt-0.5 shrink-0"></i>
        <div>
            <strong class="block text-secondary mb-0.5">Modul Selanjutnya (Branch <code>feature/menu-rating</code>):</strong>
            <span>Halaman ini akan menampilkan riwayat rating menu makanan yang Anda berikan, form untuk memperbarui rating (1 customer maksimal 1 rating aktif per menu), serta rekomendasi kuliner berdasarkan riwayat favorit Anda.</span>
        </div>
    </div>

    <!-- Riwayat Rating Customer -->
    <div class="bg-white rounded-3xl border border-accent p-6 sm:p-8 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-secondary">Riwayat Rating Menu Saya</h2>
                <p class="text-xs text-gray-500 mt-1">Daftar rating menu kuliner yang telah Anda ulas</p>
            </div>
            <span class="text-xs font-bold px-3 py-1 rounded-full bg-accent text-secondary">
                {{ $ratings->count() }} Rating Diberikan
            </span>
        </div>

        @if($ratings->isEmpty())
            <div class="text-center py-12 text-gray-500">
                <div class="w-12 h-12 rounded-xl bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-3 text-lg">
                    <i class="fa-regular fa-star"></i>
                </div>
                <p class="text-sm font-medium">Anda belum memberikan rating pada menu manapun.</p>
                <p class="text-xs text-gray-400 mt-1">Cari tempat makan favoritmu di sekitar UMS dan berikan rating pada menunya!</p>
                <a href="{{ route('home') }}" class="inline-block mt-4 text-xs font-bold text-primary hover:underline">
                    Lihat Tempat Makan &rarr;
                </a>
            </div>
        @else
            <div class="divide-y divide-accent/60">
                @foreach($ratings as $item)
                    <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <div class="text-sm font-bold text-gray-900">{{ $item->menu->nama_menu }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">
                                Tempat Makan: <span class="font-semibold text-secondary">{{ $item->menu->tempatMakan->nama ?? '-' }}</span> &bull; 
                                Harga: Rp {{ number_format($item->menu->harga, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="flex items-center text-amber-500 text-sm">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $item->rating)
                                        <i class="fa-solid fa-star"></i>
                                    @else
                                        <i class="fa-regular fa-star text-gray-300"></i>
                                    @endif
                                @endfor
                            </div>
                            <span class="text-xs font-black text-secondary">{{ $item->rating }}.0</span>
                            <span class="text-[10px] text-gray-400">{{ $item->updated_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
