@extends('layouts.app')

@section('title', 'JajanYuk – Rekomendasi Tempat Makan di Sekitar UMS')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden pt-8 pb-16 lg:py-20 bg-gradient-to-b from-accent/30 via-bglight to-bglight border-b border-accent/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <!-- Badge Kampus UMS -->
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-accent text-secondary text-xs font-semibold shadow-sm border border-amber-300">
                    <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                    <span>Website Rekomendasi Kuliner Sekitar Kampus UMS (Radius ~3 km)</span>
                </div>

                <!-- Judul & Tagline -->
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-secondary tracking-tight leading-[1.15]">
                    Temukan Makanan <br class="hidden sm:block">
                    Favoritmu, <span class="text-primary underline decoration-accent decoration-wavy decoration-2">Yuk!</span>
                </h1>

                <p class="text-base sm:text-lg text-gray-600 leading-relaxed max-w-2xl">
                    Bingung mau makan apa setelah kuliah? <strong>JajanYuk</strong> membantu mahasiswa Universitas Muhammadiyah Surakarta dan warga sekitar menemukan tempat makan enak, ramah kantong, serta rating jujur untuk tiap menu favorit.
                </p>

                <!-- Search Box -->
                <form action="{{ route('home') }}" method="GET" class="pt-2 max-w-xl mx-auto lg:mx-0">
                    @if($selectedCategory)
                        <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
                    @endif
                    <div class="relative flex items-center shadow-lg shadow-primary/10 rounded-2xl bg-white border border-accent p-1.5 focus-within:ring-2 focus-within:ring-primary focus-within:border-primary transition">
                        <div class="pl-4 text-gray-400">
                            <i class="fa-solid fa-magnifying-glass text-lg"></i>
                        </div>
                        <input type="text" 
                               name="q" 
                               value="{{ $search }}"
                               placeholder="Cari warung, ayam geprek, es teh, bakso..." 
                               class="w-full px-4 py-3 bg-transparent text-sm text-gray-800 placeholder-gray-400 focus:outline-none">
                        @if($search)
                            <a href="{{ route('home', ['kategori' => $selectedCategory]) }}" class="px-2 text-xs text-gray-400 hover:text-gray-600">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        @endif
                        <button type="submit" 
                                class="px-6 py-3 rounded-xl bg-primary hover:bg-primary-dark text-white text-sm font-semibold transition shrink-0 shadow-sm">
                            Cari
                        </button>
                    </div>
                </form>

                <!-- Info Highlights -->
                <div class="pt-4 flex flex-wrap items-center justify-center lg:justify-start gap-6 text-xs text-gray-500 font-medium">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check text-emerald-600"></i>
                        <span>Tanpa perlu login untuk melihat menu</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-star text-amber-500"></i>
                        <span>Rating per-menu makanan</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-map-pin text-primary"></i>
                        <span>Dilengkapi tautan Google Maps</span>
                    </div>
                </div>
            </div>

            <!-- Hero Visual Card -->
            <div class="lg:col-span-5 relative">
                <div class="relative mx-auto max-w-md bg-white rounded-3xl p-5 shadow-2xl border border-accent/80">
                    <div class="relative rounded-2xl overflow-hidden aspect-[4/3] bg-amber-50">
                        <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=800&q=80" 
                             alt="Kuliner Sekitar UMS" 
                             class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4 text-white">
                            <span class="inline-block px-2.5 py-0.5 rounded-full bg-primary text-[11px] font-semibold mb-1">
                                Rekomendasi Terverifikasi
                            </span>
                            <h3 class="text-lg font-bold">Kuliner Mahasiswa UMS</h3>
                            <p class="text-xs text-white/90">Pilihan aneka warung makan dalam jangkauan jalan kaki & motor.</p>
                        </div>
                    </div>

                    <!-- Mini Highlight Stats -->
                    <div class="grid grid-cols-3 gap-3 mt-4 text-center">
                        <div class="p-3 rounded-2xl bg-bglight border border-accent/60">
                            <div class="text-xl font-extrabold text-secondary">3 km</div>
                            <div class="text-[11px] text-gray-500 font-medium">Radius UMS</div>
                        </div>
                        <div class="p-3 rounded-2xl bg-bglight border border-accent/60">
                            <div class="text-xl font-extrabold text-primary">1-5 ★</div>
                            <div class="text-[11px] text-gray-500 font-medium">Rating Menu</div>
                        </div>
                        <div class="p-3 rounded-2xl bg-bglight border border-accent/60">
                            <div class="text-xl font-extrabold text-secondary">100%</div>
                            <div class="text-[11px] text-gray-500 font-medium">Lokal & Nyata</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Category Filter Section -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-black text-secondary">Kategori Makanan</h2>
            <p class="text-xs text-gray-500 mt-1">Pilih kategori kuliner yang sedang kamu inginkan hari ini</p>
        </div>
        @if($selectedCategory)
            <a href="{{ route('home', ['q' => $search]) }}" class="text-xs font-semibold text-primary hover:underline">
                Reset Filter <i class="fa-solid fa-rotate-left ml-1"></i>
            </a>
        @endif
    </div>

    <div class="flex items-center gap-3 overflow-x-auto pb-4 scrollbar-none">
        <a href="{{ route('home', ['q' => $search]) }}" 
           class="px-5 py-2.5 rounded-2xl text-xs font-semibold shrink-0 transition-all border 
                  {{ !$selectedCategory ? 'bg-secondary text-white border-secondary shadow-md' : 'bg-white text-gray-700 border-accent hover:border-primary' }}">
            <i class="fa-solid fa-border-all mr-1.5"></i> Semua Kategori
        </a>
        @foreach($kategoriList as $kat)
            <a href="{{ route('home', ['kategori' => $kat->slug, 'q' => $search]) }}" 
               class="px-5 py-2.5 rounded-2xl text-xs font-semibold shrink-0 transition-all border flex items-center gap-2
                      {{ $selectedCategory === $kat->slug ? 'bg-primary text-white border-primary shadow-md shadow-primary/20' : 'bg-white text-gray-700 border-accent hover:border-primary hover:bg-accent/40' }}">
                <span>{{ $kat->nama }}</span>
                <span class="text-[10px] px-1.5 py-0.5 rounded-full {{ $selectedCategory === $kat->slug ? 'bg-white/20 text-white' : 'bg-accent text-secondary' }}">
                    {{ $kat->menu_count }}
                </span>
            </a>
        @endforeach
    </div>
</section>

<!-- Eatery List Section -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-black text-secondary">Daftar Tempat Makan di Sekitar UMS</h2>
            <p class="text-xs text-gray-500 mt-1">
                @if($search)
                    Hasil pencarian untuk "<span class="font-semibold text-secondary">{{ $search }}</span>" &bull; 
                @endif
                Ditemukan <span class="font-bold text-primary">{{ $tempatMakanList->count() }}</span> tempat makan terverifikasi
            </p>
        </div>
    </div>

    @if($tempatMakanList->isEmpty())
        <!-- Empty State -->
        <div class="p-12 text-center bg-white rounded-3xl border border-accent max-w-lg mx-auto shadow-sm">
            <div class="w-16 h-16 rounded-2xl bg-accent text-secondary flex items-center justify-center text-2xl mx-auto mb-4">
                <i class="fa-solid fa-utensils"></i>
            </div>
            <h3 class="text-lg font-bold text-secondary">Belum ada tempat makan ditemukan</h3>
            <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                Tidak ada tempat makan yang sesuai dengan kata kunci atau filter kategori yang kamu pilih.
            </p>
            <a href="{{ route('home') }}" class="inline-block mt-5 px-5 py-2.5 rounded-full bg-primary text-white text-xs font-semibold hover:bg-primary-dark transition shadow-sm">
                Lihat Semua Tempat Makan
            </a>
        </div>
    @else
        <!-- Grid Tempat Makan -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($tempatMakanList as $tempat)
                @php
                    $menus = $tempat->menu;
                    $minPrice = $menus->min('harga');
                    $maxPrice = $menus->max('harga');
                    $foto = $tempat->fotoUtama->foto_path ?? 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=600&q=80';
                @endphp
                <div class="bg-white rounded-3xl border border-accent/80 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                    <!-- Foto Tempat Makan -->
                    <div class="relative aspect-[16/10] bg-gray-100 overflow-hidden">
                        <img src="{{ $foto }}" 
                             alt="{{ $tempat->nama }}" 
                             class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                        
                        <!-- Status Terbit Badge -->
                        <div class="absolute top-3 left-3">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-emerald-600 text-white shadow-sm">
                                <i class="fa-solid fa-check text-[9px]"></i> Terverifikasi UMS
                            </span>
                        </div>

                        <!-- Kisaran Harga Badge -->
                        <div class="absolute bottom-3 right-3">
                            <span class="inline-block px-3 py-1 rounded-xl text-xs font-bold bg-white/95 text-secondary shadow-md backdrop-blur-sm">
                                @if($minPrice && $maxPrice)
                                    Rp {{ number_format($minPrice, 0, ',', '.') }} - {{ number_format($maxPrice, 0, ',', '.') }}
                                @else
                                    Harga terjangkau
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Detail Tempat Makan -->
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="text-xl font-bold text-secondary leading-snug hover:text-primary transition">
                                    <a href="{{ route('tempat-makan.detail', $tempat->slug) }}">
                                        {{ $tempat->nama }}
                                    </a>
                                </h3>
                            </div>

                            <p class="text-xs text-gray-500 mt-2 line-clamp-2 leading-relaxed">
                                {{ $tempat->deskripsi }}
                            </p>

                            <!-- Alamat & Google Maps Link -->
                            <div class="mt-4 pt-3 border-t border-accent/60 flex items-start gap-2 text-xs text-gray-600">
                                <i class="fa-solid fa-location-dot text-primary shrink-0 mt-0.5"></i>
                                <span class="line-clamp-2">{{ $tempat->alamat }}</span>
                            </div>

                            @if($tempat->google_maps_url)
                                <div class="mt-2 text-right">
                                    <a href="{{ $tempat->google_maps_url }}" 
                                       target="_blank" 
                                       rel="noopener noreferrer" 
                                       class="inline-flex items-center gap-1 text-[11px] font-semibold text-primary hover:text-primary-dark transition">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Google Maps
                                    </a>
                                </div>
                            @endif

                            <!-- Menu Highlights & Individual Ratings -->
                            <div class="mt-5 pt-4 border-t border-accent/80">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs font-bold uppercase tracking-wider text-secondary">
                                        <i class="fa-solid fa-utensils text-primary mr-1"></i> Menu & Rating
                                    </span>
                                    <span class="text-[10px] text-gray-500">Rating per-menu</span>
                                </div>

                                <div class="space-y-2.5">
                                    @forelse($menus->take(3) as $menuItem)
                                        @php
                                            $avg = $menuItem->averageRating();
                                            $ratingCount = $menuItem->ratings->count();
                                        @endphp
                                        <div class="p-2.5 rounded-2xl bg-bglight border border-accent/60 flex items-center justify-between text-xs">
                                            <div class="truncate pr-2">
                                                <div class="font-semibold text-gray-800 truncate">{{ $menuItem->nama_menu }}</div>
                                                <div class="text-[11px] font-medium text-amber-800">
                                                    Rp {{ number_format($menuItem->harga, 0, ',', '.') }}
                                                </div>
                                            </div>
                                            <div class="text-right shrink-0">
                                                @if($avg > 0)
                                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg bg-amber-100 text-amber-900 font-bold text-xs">
                                                        <i class="fa-solid fa-star text-amber-500 text-[10px]"></i> {{ number_format($avg, 1) }}
                                                    </span>
                                                    <div class="text-[9px] text-gray-500 mt-0.5">({{ $ratingCount }} ulasan)</div>
                                                @else
                                                    <span class="text-[10px] text-gray-500 italic">Belum ada rating</span>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-xs text-gray-500 italic py-2">Daftar menu sedang diperbarui pemilik.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- Card Action Button -->
                        <div class="mt-6 pt-4 border-t border-accent">
                            <a href="{{ route('tempat-makan.detail', $tempat->slug) }}" 
                               class="w-full inline-flex items-center justify-center gap-2 py-3 rounded-2xl bg-accent hover:bg-primary hover:text-white text-secondary text-xs font-bold transition-all duration-200">
                                <span>Lihat Seluruh Menu & Detail</span>
                                <i class="fa-solid fa-arrow-right text-[11px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
