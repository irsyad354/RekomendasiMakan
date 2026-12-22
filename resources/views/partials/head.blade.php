<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#FFF9F2">
<title>{{ trim($__env->yieldContent('title')) ? trim($__env->yieldContent('title')).' · ' : '' }}JajanYuk – Tempat Makan Sekitar UMS</title>
<meta name="description" content="@yield('description', 'Temukan tempat makan di sekitar UMS lengkap dengan menu, harga, jam buka, dan lokasi Google Maps.')">
<link rel="icon" href="{{ asset('favicon.ico') }}">
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
