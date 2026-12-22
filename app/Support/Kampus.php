<?php

namespace App\Support;

/**
 * Titik pusat peta: Universitas Muhammadiyah Surakarta.
 */
class Kampus
{
    public const NAMA = 'Universitas Muhammadiyah Surakarta';

    public const LATITUDE = -7.557847;

    public const LONGITUDE = 110.771790;

    public const RADIUS_KM = 3.0;

    /** Jarak garis lurus (haversine) dari kampus, dalam km. */
    public static function jarakKm(float $lat, float $lng): float
    {
        $r = 6371.0;
        $dLat = deg2rad($lat - self::LATITUDE);
        $dLng = deg2rad($lng - self::LONGITUDE);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad(self::LATITUDE)) * cos(deg2rad($lat)) * sin($dLng / 2) ** 2;

        return $r * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    /** @return array{nama: string, lat: float, lng: float, radius: float} */
    public static function data(): array
    {
        return [
            'nama' => self::NAMA,
            'lat' => self::LATITUDE,
            'lng' => self::LONGITUDE,
            'radius' => self::RADIUS_KM,
        ];
    }
}
