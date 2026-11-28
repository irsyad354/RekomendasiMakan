<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JajanYuk – Rekomendasi Tempat Makan Sekitar UMS')</title>
    <!-- Google Fonts Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#D97736',
                        'primary-dark': '#B85E22',
                        secondary: '#8B4513',
                        accent: '#F5E6D3',
                        'accent-light': '#FAF2E9',
                        bglight: '#FFF9F2',
                        ink: '#333333',
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #FFF9F2;
            color: #333333;
        }
        .bg-pattern {
            background-image: radial-gradient(#D97736 0.75px, transparent 0.75px), radial-gradient(#D97736 0.75px, #FFF9F2 0.75px);
            background-size: 30px 30px;
            background-position: 0 0, 15px 15px;
            opacity: 0.08;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-bglight text-ink antialiased">

    <!-- Header & Navbar -->
    <header class="bg-white/95 backdrop-blur-md border-b border-accent sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand / Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-primary to-secondary flex items-center justify-center text-white shadow-md shadow-primary/20 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-utensils text-xl"></i>
                    </div>
                    <div>
                        <span class="text-2xl font-extrabold tracking-tight text-secondary block leading-none">
                            Jajan<span class="text-primary">Yuk</span>
                        </span>
                        <span class="text-xs font-medium text-amber-700 tracking-wider uppercase block mt-1">
                            Sekitar UMS Solo
                        </span>
                    </div>
                </a>

                <!-- Navigation Center (Desktop Info) -->
                <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-700">
                    <a href="{{ route('home') }}" class="hover:text-primary transition-colors flex items-center gap-1.5">
                        <i class="fa-solid fa-compass text-primary"></i> Jelajah Rekomendasi
                    </a>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-accent text-secondary border border-amber-300">
                        <i class="fa-solid fa-location-dot"></i> Radius ~3 km Kampus UMS
                    </span>
                </nav>

                <!-- Auth Action (Hanya SATU Tombol Login di pojok kanan atas untuk Guest) -->
                <div class="flex items-center gap-3">
                    @guest
                        <a href="{{ route('auth.select-role') }}" 
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary hover:bg-primary-dark text-white text-sm font-semibold shadow-md shadow-primary/25 hover:shadow-lg transition-all duration-200 hover:-translate-y-0.5">
                            <i class="fa-solid fa-arrow-right-to-bracket"></i>
                            <span>Login</span>
                        </a>
                    @else
                        <!-- Authenticated User Menu -->
                        <div class="flex items-center gap-3">
                            <div class="text-right hidden sm:block">
                                <div class="text-xs font-semibold text-gray-900 leading-tight">{{ Auth::user()->name }}</div>
                                <span class="inline-block text-[11px] font-medium px-2 py-0.5 rounded-full mt-0.5
                                    @if(Auth::user()->isAdmin()) bg-red-100 text-red-700
                                    @elseif(Auth::user()->isPemilikToko()) bg-amber-100 text-amber-800
                                    @else bg-emerald-100 text-emerald-800 @endif">
                                    {{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}
                                </span>
                            </div>

                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-xl bg-accent text-secondary text-xs font-semibold hover:bg-amber-200 transition">
                                    <i class="fa-solid fa-gauge mr-1"></i> Admin
                                </a>
                            @elseif(Auth::user()->isPemilikToko())
                                <a href="{{ route('pemilik.dashboard') }}" class="px-3 py-2 rounded-xl bg-accent text-secondary text-xs font-semibold hover:bg-amber-200 transition">
                                    <i class="fa-solid fa-store mr-1"></i> Toko Saya
                                </a>
                            @else
                                <a href="{{ route('customer.dashboard') }}" class="px-3 py-2 rounded-xl bg-accent text-secondary text-xs font-semibold hover:bg-amber-200 transition">
                                    <i class="fa-solid fa-star mr-1"></i> Rating Saya
                                </a>
                            @endif

                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" 
                                        class="p-2.5 rounded-xl border border-gray-200 text-gray-600 hover:text-red-600 hover:border-red-200 hover:bg-red-50 transition" 
                                        title="Keluar">
                                    <i class="fa-solid fa-power-off"></i>
                                </button>
                            </form>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </header>

    <!-- Flash Alert Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center gap-3 text-sm shadow-sm mb-4">
                <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('info'))
            <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200 text-blue-800 flex items-center gap-3 text-sm shadow-sm mb-4">
                <i class="fa-solid fa-circle-info text-blue-600 text-lg"></i>
                <span>{{ session('info') }}</span>
            </div>
        @endif
        @if(session('warning'))
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 flex items-center gap-3 text-sm shadow-sm mb-4">
                <i class="fa-solid fa-triangle-exclamation text-amber-600 text-lg"></i>
                <span>{{ session('warning') }}</span>
            </div>
        @endif
        @if($errors->any())
            <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm shadow-sm mb-4">
                <div class="flex items-center gap-2 font-semibold mb-1">
                    <i class="fa-solid fa-circle-xmark text-red-600"></i>
                    <span>Terdapat beberapa kesalahan:</span>
                </div>
                <ul class="list-disc list-inside text-xs space-y-0.5 text-red-700 ml-4">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-accent mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Kolom 1: Brand Info -->
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-white">
                            <i class="fa-solid fa-utensils"></i>
                        </div>
                        <span class="text-xl font-extrabold text-secondary">
                            Jajan<span class="text-primary">Yuk</span>
                        </span>
                    </div>
                    <p class="text-gray-600 text-sm leading-relaxed max-w-md">
                        <strong>JajanYuk</strong> adalah platform rekomendasi tempat makan di sekitar Universitas Muhammadiyah Surakarta (radius ~3 km). Dirancang untuk membantu mahasiswa dan warga sekitar menemukan kuliner nikmat, murah, dan terverifikasi.
                    </p>
                    <p class="text-xs text-amber-800 font-medium">
                        <i class="fa-solid fa-quote-left mr-1"></i> Temukan Makanan Favoritmu, Yuk! <i class="fa-solid fa-quote-right ml-1"></i>
                    </p>
                </div>

                <!-- Kolom 2: Navigasi Cepat -->
                <div>
                    <h4 class="font-bold text-sm text-secondary uppercase tracking-wider mb-3">Tautan</h4>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><a href="{{ route('home') }}" class="hover:text-primary transition">Beranda</a></li>
                        <li><a href="{{ route('auth.select-role') }}" class="hover:text-primary transition">Pilihan Login</a></li>
                        <li><a href="{{ route('auth.pemilik.register') }}" class="hover:text-primary transition">Daftar Pemilik Toko</a></li>
                        <li><a href="{{ route('auth.customer.register') }}" class="hover:text-primary transition">Daftar Customer</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Area Layanan -->
                <div>
                    <h4 class="font-bold text-sm text-secondary uppercase tracking-wider mb-3">Area Cakupan</h4>
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Wilayah Kampus 1, Kampus 2, & Kampus 4 UMS, Pabelan, Kartasura, Gonilan, Mendungan, dan sekitarnya (Radius ~3 km).
                    </p>
                    <div class="mt-4 pt-4 border-t border-accent text-xs text-gray-500">
                        &copy; {{ date('Y') }} <strong>JajanYuk</strong>. Project Kelompok UMS.
                    </div>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
