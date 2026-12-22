<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('kode') · JajanYuk</title>
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-cream px-4 font-sans antialiased">
    <main class="max-w-md text-center">
        <span class="mx-auto grid size-16 place-items-center rounded-2xl bg-primary-soft text-2xl text-primary"><i class="fa-solid @yield('icon', 'fa-bowl-food')"></i></span>
        <p class="mt-6 text-sm font-semibold tracking-widest text-primary">@yield('kode')</p>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight">@yield('judul')</h1>
        <p class="mt-2 text-muted">@yield('pesan')</p>
        <div class="mt-8 flex justify-center gap-2">
            @yield('aksi')
            <a href="/" class="btn btn-primary"><i class="fa-solid fa-house"></i> Ke daftar tempat</a>
        </div>
    </main>
</body>
</html>
