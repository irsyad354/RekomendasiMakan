<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="flex min-h-screen flex-col font-sans antialiased">
    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 btn btn-primary">Lewati ke konten</a>

    <header class="sticky top-0 z-40 border-b border-line/70 bg-cream/85 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6">
            @include('partials.logo')

            <nav class="flex items-center gap-1.5 sm:gap-2">
                <a href="{{ route('home') }}" class="btn btn-ghost hidden sm:inline-flex">Jelajahi</a>
                <a href="{{ route('peta') }}" @class(['btn btn-ghost', 'text-primary-dark' => request()->routeIs('peta')])><i class="fa-solid fa-map-location-dot"></i> Peta</a>
                @auth
                    <a href="{{ auth()->user()->dashboardRoute() }}" class="btn btn-outline">
                        <i class="fa-regular fa-circle-user"></i>
                        <span class="max-w-28 truncate">{{ \Illuminate\Support\Str::of(auth()->user()->name)->before(' ') }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-ghost" title="Keluar"><i class="fa-solid fa-arrow-right-from-bracket"></i><span class="sr-only">Keluar</span></button>
                    </form>
                @else
                    <a href="{{ route('auth.select-role') }}" class="btn btn-primary">Masuk</a>
                @endauth
            </nav>
        </div>
    </header>

    <div class="mx-auto w-full max-w-6xl px-4 sm:px-6">
        <x-flash class="mt-4" />
    </div>

    <main id="konten" class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-line/70 bg-cream-deep/60">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 sm:grid-cols-[1.5fr_1fr_1fr] sm:px-6">
            <div>
                @include('partials.logo')
                <p class="mt-3 max-w-sm text-sm text-muted">Temukan Makanan Favoritmu, Yuk! Daftar tempat makan dalam radius 3 km dari Universitas Muhammadiyah Surakarta, lengkap dengan harga dan jam buka.</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold">Jelajahi</h3>
                <ul class="mt-3 space-y-2 text-sm text-muted">
                    <li><a class="hover:text-primary" href="{{ route('home') }}">Semua tempat</a></li>
                    <li><a class="hover:text-primary" href="{{ route('peta') }}">Peta kuliner</a></li>
                    <li><a class="hover:text-primary" href="{{ route('home', ['max' => 15000]) }}">Di bawah Rp 15.000</a></li>
                    <li><a class="hover:text-primary" href="{{ route('home', ['urut' => 'termurah']) }}">Paling murah</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-sm font-semibold">Untuk pemilik warung</h3>
                <ul class="mt-3 space-y-2 text-sm text-muted">
                    <li><a class="hover:text-primary" href="{{ route('auth.pemilik.register') }}">Daftarkan warung Anda</a></li>
                    <li><a class="hover:text-primary" href="{{ route('auth.pemilik.login') }}">Masuk pemilik toko</a></li>
                </ul>
            </div>
        </div>
        <p class="border-t border-line/70 py-4 text-center text-xs text-muted">&copy; {{ date('Y') }} JajanYuk · Proyek mahasiswa UMS</p>
    </footer>

    @include('partials.dialog')
</body>
</html>
