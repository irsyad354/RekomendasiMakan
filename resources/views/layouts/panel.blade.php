@php
    $user = auth()->user();
    $menuPanel = $user->isAdmin()
        ? [
            ['admin.dashboard', 'Ringkasan', 'fa-gauge', 'admin.dashboard'],
            ['admin.pengajuan.index', 'Pengajuan', 'fa-inbox', 'admin.pengajuan.*'],
            ['admin.tempat.index', 'Tempat makan', 'fa-store', 'admin.tempat.*|kelola.*'],
            ['admin.kategori.index', 'Kategori', 'fa-tags', 'admin.kategori.*'],
            ['admin.pengguna.index', 'Pengguna', 'fa-users', 'admin.pengguna.*'],
            ['admin.rating.index', 'Rating', 'fa-star', 'admin.rating.*'],
        ]
        : [
            ['pemilik.dashboard', 'Tempat saya', 'fa-store', 'pemilik.dashboard|kelola.*'],
            ['kelola.tempat.create', 'Tambah tempat', 'fa-plus', '__none'],
        ];
    $menunggu = $user->isAdmin() ? \App\Models\Pengajuan::where('status', 'menunggu')->count() : 0;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen font-sans antialiased">
    <header class="sticky top-0 z-40 border-b border-line/70 bg-cream/90 backdrop-blur-md">
        <div class="flex h-16 items-center justify-between gap-3 px-4 sm:px-6">
            <div class="flex items-center gap-2">
                <button type="button" id="tombol-sidebar" class="btn btn-ghost px-2.5" aria-controls="sidebar" aria-expanded="true">
                    <i class="fa-solid fa-bars"></i><span class="sr-only">Menu</span>
                </button>
                @include('partials.logo')
                <span class="ml-1 hidden rounded-full bg-primary-soft px-2.5 py-1 text-xs font-medium text-primary-dark sm:inline">
                    {{ $user->isAdmin() ? 'Admin' : 'Pemilik toko' }}
                </span>
            </div>
            <div class="flex items-center gap-1.5">
                <a href="{{ route('home') }}" class="btn btn-ghost hidden sm:inline-flex" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square text-xs"></i> Lihat situs</a>
                <span class="hidden text-sm text-muted md:inline">{{ $user->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline"><i class="fa-solid fa-arrow-right-from-bracket"></i><span class="hidden sm:inline">Keluar</span></button>
                </form>
            </div>
        </div>
    </header>

    <div id="panel-wrap" class="lg:grid lg:grid-cols-[15rem_1fr]">
        <script>
            if (localStorage.getItem('sidebar') === 'tutup') {
                document.getElementById('panel-wrap').classList.add('sidebar-tutup');
            }
        </script>
        <aside id="sidebar" class="hidden border-b border-line/70 bg-cream px-3 py-4 lg:sticky lg:top-16 lg:block lg:h-[calc(100vh-4rem)] lg:border-r lg:border-b-0">
            <nav class="space-y-1">
                @foreach ($menuPanel as [$rute, $label, $icon, $pola])
                    @php $aktif = request()->routeIs(...explode('|', $pola)); @endphp
                    <a href="{{ route($rute) }}" @class(['nav-link', 'nav-link-active' => $aktif]) @if($aktif) aria-current="page" @endif>
                        <i class="fa-solid {{ $icon }} w-4 text-center"></i>
                        <span class="flex-1">{{ $label }}</span>
                        @if ($rute === 'admin.pengajuan.index' && $menunggu)
                            <span class="rounded-full bg-primary px-2 py-0.5 text-[11px] font-semibold text-white">{{ $menunggu }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>
        </aside>

        <main id="konten" class="min-w-0 px-4 py-6 sm:px-8 sm:py-8">
            <div class="mx-auto max-w-5xl">
                <x-flash class="mb-6" />
                @hasSection('heading')
                    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                        <div>
                            @hasSection('breadcrumb')
                                <div class="mb-1 text-sm text-muted">@yield('breadcrumb')</div>
                            @endif
                            <h1 class="text-2xl font-semibold tracking-tight">@yield('heading')</h1>
                            @hasSection('subheading')
                                <p class="mt-1 text-sm text-muted">@yield('subheading')</p>
                            @endif
                        </div>
                        <div class="flex flex-wrap gap-2">@yield('actions')</div>
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>

    <style>
        @media (min-width: 1024px) {
            #panel-wrap.sidebar-tutup { grid-template-columns: 1fr; }
            #panel-wrap.sidebar-tutup #sidebar { display: none; }
        }
    </style>
    <script>
        (function () {
            const tombol = document.getElementById('tombol-sidebar');
            const wrap = document.getElementById('panel-wrap');
            const sidebar = document.getElementById('sidebar');
            const desktop = window.matchMedia('(min-width: 1024px)');

            function sinkron() {
                const terbuka = desktop.matches
                    ? !wrap.classList.contains('sidebar-tutup')
                    : !sidebar.classList.contains('hidden');
                tombol.setAttribute('aria-expanded', terbuka);
            }

            tombol.addEventListener('click', function () {
                if (desktop.matches) {
                    const tutup = wrap.classList.toggle('sidebar-tutup');
                    try { localStorage.setItem('sidebar', tutup ? 'tutup' : 'buka'); } catch (e) {}
                } else {
                    sidebar.classList.toggle('hidden');
                }
                sinkron();
            });

            desktop.addEventListener('change', sinkron);
            sinkron();
        })();
    </script>

    @include('partials.dialog')
</body>
</html>
