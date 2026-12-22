<?php

if (! function_exists('rupiah')) {
    /**
     * Format angka bulat menjadi Rupiah, contoh: "Rp 12.000".
     */
    function rupiah(int|float|string|null $nilai): string
    {
        return 'Rp '.number_format((int) $nilai, 0, ',', '.');
    }
}

if (! function_exists('foto_url')) {
    /**
     * URL publik foto: mendukung URL eksternal (seeder) dan file di disk public.
     */
    function foto_url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset('storage/'.ltrim($path, '/'));
    }
}

if (! function_exists('jarak_label')) {
    /**
     * Label jarak yang mudah dibaca: "450 m" atau "1,2 km".
     */
    function jarak_label(float $km): string
    {
        return $km < 1
            ? round($km * 1000 / 10) * 10 .' m'
            : number_format($km, 1, ',', '.').' km';
    }
}
