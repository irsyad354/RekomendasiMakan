<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Rating;
use App\Models\TempatMakan;
use App\Support\Kampus;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

class HomeController extends Controller
{
    public const URUTAN = [
        'terbaru' => 'Terbaru',
        'termurah' => 'Harga termurah',
        'nama' => 'Nama A–Z',
    ];

    /**
     * Beranda: daftar tempat Terbit + pencarian + filter (F-01, F-02, F-03).
     */
    public function index(Request $request): View
    {
        $kategoriList = Kategori::orderBy('nama')->get();
        [$filter, $errors] = $this->bacaFilter($request);
        // Bagikan galat filter ke semua view (termasuk komponen <x-field-error>).
        if ($errors->isNotEmpty()) {
            view()->share('errors', (new ViewErrorBag)->put('default', $errors));
        }

        $query = TempatMakan::terbit()
            ->with(['fotoUtama', 'jamBuka', 'menu:id,tempat_makan_id,kategori_id', 'menu.kategori:id,nama'])
            ->withMin('menu', 'harga')
            ->withMax('menu', 'harga')
            ->withAvg('ratings', 'rating')
            ->withCount('ratings');

        if ($filter['q'] !== '') {
            $q = $filter['q'];
            $query->where(function (Builder $w) use ($q): void {
                $w->where('nama', 'like', "%{$q}%")
                    ->orWhereHas('menu', fn (Builder $m) => $m->where('nama_menu', 'like', "%{$q}%"));
            });
        }

        // Filter berlaku per menu: tempat tampil jika minimal satu menu memenuhi semua filter.
        if ($filter['kategori'] || $filter['min'] !== null || $filter['max'] !== null) {
            $query->whereHas('menu', fn (Builder $m) => $this->kondisiMenu($m, $filter));
        }

        match ($filter['urut']) {
            'termurah' => $query->orderBy('menu_min_harga')->orderBy('nama'),
            'nama' => $query->orderBy('nama'),
            default => $query->orderByDesc('diterbitkan_pada')->orderByDesc('id'),
        };

        $tempatList = $query->paginate(12)->withQueryString();
        $adaFilter = $filter['q'] !== '' || $filter['kategori'] || $filter['min'] !== null || $filter['max'] !== null;
        $totalTerbit = $adaFilter ? null : $tempatList->total();
        $filterQuery = $this->filterQuery($filter);

        return view('home', [
            'tempatList' => $tempatList,
            'kategoriList' => $kategoriList,
            'filter' => $filter,
            'adaFilter' => $adaFilter,
            'totalTerbit' => $totalTerbit,
            'filterQuery' => $filterQuery,
            'urutanList' => self::URUTAN,
        ]);
    }

    /**
     * Detail tempat makan (F-04, F-05). Non-Terbit => 404.
     */
    public function detail(Request $request, string $slug): View
    {
        $tempat = TempatMakan::terbit()->where('slug', $slug)->firstOrFail();
        [$filter] = $this->bacaFilter($request);

        $data = self::dataDetail($tempat, $request->user()?->isCustomer() ? $request->user()->id : null, $filter);

        return view('tempat.show', $data + ['filter' => $filter]);
    }

    /**
     * Data bersama untuk halaman detail publik dan pratinjau pengajuan admin (FR-11.2).
     *
     * @return array<string, mixed>
     */
    public static function dataDetail(TempatMakan $tempat, ?int $customerId = null, ?array $filter = null): array
    {
        $tempat->load(['fotoTempat', 'jamBuka', 'pemilik']);

        $menu = $tempat->menu()
            ->with('kategori')
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->orderBy('harga')
            ->get();

        $ratingSaya = $customerId
            ? Rating::where('user_id', $customerId)->whereIn('menu_id', $menu->pluck('id'))->pluck('rating', 'menu_id')
            : collect();

        // Tandai menu yang cocok dengan filter aktif dari beranda.
        $adaFilter = $filter && ($filter['kategori'] || $filter['min'] !== null || $filter['max'] !== null);
        $cocok = [];
        if ($adaFilter) {
            $kategoriSlug = $filter['kategori'];
            foreach ($menu as $m) {
                $ok = (! $kategoriSlug || in_array($m->kategori?->slug, $kategoriSlug, true))
                    && ($filter['min'] === null || $m->harga >= $filter['min'])
                    && ($filter['max'] === null || $m->harga <= $filter['max']);
                if ($ok) {
                    $cocok[$m->id] = true;
                }
            }
        }

        $hargaMin = $menu->min('harga');
        $hargaMax = $menu->max('harga');

        return [
            'dataPeta' => $tempat->punya_koordinat ? [
                'mode' => 'mini',
                'kampus' => Kampus::data(),
                'tempat' => [$tempat->keDataPeta($hargaMin, $hargaMax)],
            ] : null,
            'tempat' => $tempat,
            'menuPerKategori' => $menu->groupBy(fn ($m) => $m->kategori?->nama ?? 'Lainnya')->sortKeys(),
            'jumlahMenu' => $menu->count(),
            'hargaMin' => $hargaMin,
            'hargaMax' => $hargaMax,
            'ratingSaya' => $ratingSaya,
            'menuCocok' => $cocok,
        ];
    }

    /**
     * Membaca & memvalidasi parameter filter dari URL (FR-03.4, FR-03.5).
     *
     * @return array{0: array{q: string, kategori: list<string>, min: ?int, max: ?int, urut: string}, 1: MessageBag}
     */
    private function bacaFilter(Request $request): array
    {
        $input = [
            'min' => $request->query('min'),
            'max' => $request->query('max'),
        ];

        $validator = Validator::make($input, [
            'min' => ['nullable', 'integer', 'min:0'],
            'max' => ['nullable', 'integer', 'min:0'],
        ], [
            'integer' => 'Masukkan angka bulat tanpa titik atau koma.',
            'min' => 'Harga tidak boleh negatif.',
        ]);

        $errors = $validator->errors();
        $min = filled($input['min']) && ! $errors->has('min') ? (int) $input['min'] : null;
        $max = filled($input['max']) && ! $errors->has('max') ? (int) $input['max'] : null;

        if ($min !== null && $max !== null && $min > $max) {
            $errors->add('max', 'Harga maksimum harus lebih besar atau sama dengan harga minimum.');
        }

        // Filter harga tidak dijalankan jika ada galat validasi.
        if ($errors->isNotEmpty()) {
            $min = $max = null;
        }

        $kategori = array_values(array_filter(array_map('strval', (array) $request->query('kategori', []))));
        $urut = $request->query('urut');

        return [[
            'q' => trim(mb_substr((string) $request->query('q', ''), 0, 100)),
            'kategori' => $kategori,
            'min' => $min,
            'max' => $max,
            'urut' => array_key_exists((string) $urut, self::URUTAN) ? $urut : 'terbaru',
        ], $errors];
    }

    private function kondisiMenu(Builder $m, array $filter): void
    {
        if ($filter['kategori']) {
            $m->whereHas('kategori', fn (Builder $k) => $k->whereIn('slug', $filter['kategori']));
        }
        if ($filter['min'] !== null) {
            $m->where('harga', '>=', $filter['min']);
        }
        if ($filter['max'] !== null) {
            $m->where('harga', '<=', $filter['max']);
        }
    }

    /** Parameter filter yang diteruskan ke halaman detail untuk menandai menu cocok. */
    private function filterQuery(array $filter): array
    {
        return array_filter([
            'kategori' => $filter['kategori'] ?: null,
            'min' => $filter['min'],
            'max' => $filter['max'],
        ], fn ($v) => $v !== null);
    }
}
