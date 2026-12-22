<?php

namespace App\Http\Controllers;

use App\Models\TempatMakan;
use App\Support\Kampus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PetaController extends Controller
{
    /**
     * Peta JajanYuk: pin semua tempat Terbit yang sudah punya koordinat.
     */
    public function index(Request $request): View
    {
        $terbit = TempatMakan::terbit();

        $tempat = (clone $terbit)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->with(['fotoUtama', 'jamBuka'])
            ->withMin('menu', 'harga')
            ->withMax('menu', 'harga')
            ->get()
            ->sortBy(fn (TempatMakan $t) => $t->jarakKampusKm())
            ->values();

        $fokus = (string) $request->query('tempat', '');

        return view('peta.index', [
            'tempatList' => $tempat,
            'belumDipetakan' => (clone $terbit)->where(fn ($q) => $q->whereNull('latitude')->orWhereNull('longitude'))->count(),
            'fokus' => $tempat->contains('slug', $fokus) ? $fokus : null,
            'config' => [
                'mode' => 'peta',
                'kampus' => Kampus::data(),
                'tempat' => $tempat->map->keDataPeta()->all(),
                'fokus' => $tempat->contains('slug', $fokus) ? $fokus : null,
            ],
        ]);
    }
}
