<?php

namespace App\Http\Controllers\Kelola;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\TempatMakan;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/**
 * Form data tempat, jam buka, foto, dan menu (F-07). Dipakai pemilik (miliknya) dan admin (semua).
 */
class TempatController extends Controller
{
    public function create(Request $request): View
    {
        $tempat = new TempatMakan;
        $tempat->setRelation('jamBuka', collect());

        return view('kelola.tempat.create', [
            'tempat' => $tempat,
            'pemilikList' => $this->pemilikList($request),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request, null);

        $tempat = DB::transaction(function () use ($request, $data) {
            $tempat = TempatMakan::create([
                ...$this->kolomTempat($data),
                'user_id' => $request->user()->isAdmin() ? ($data['pemilik_id'] ?? null) : $request->user()->id,
                'status' => 'draft',
            ]);
            $this->simpanJam($tempat, $data['jam'] ?? []);

            return $tempat;
        });

        return redirect()->route('kelola.tempat.edit', $tempat)
            ->with('success', 'Draf tempat tersimpan. Lanjutkan dengan menambah foto dan menu.');
    }

    public function edit(Request $request, TempatMakan $tempat): View
    {
        Gate::authorize('view', $tempat);

        $tempat->load([
            'jamBuka', 'fotoTempat', 'pemilik',
            'menu' => fn ($q) => $q->with('kategori')->orderBy('kategori_id')->orderBy('harga'),
            'pengajuan.pemeriksa',
        ]);

        return view('kelola.tempat.edit', [
            'tempat' => $tempat,
            'bolehUbah' => Gate::allows('update', $tempat),
            'kekurangan' => $tempat->kekurangan(),
            'pemilikList' => $this->pemilikList($request),
            'kategoriAda' => Kategori::exists(),
        ]);
    }

    public function update(Request $request, TempatMakan $tempat): RedirectResponse
    {
        if (Gate::denies('update', $tempat)) {
            return back()->with('error', $tempat->status === 'menunggu'
                ? 'Data sedang diperiksa admin dan tidak bisa diubah. Tarik pengajuan terlebih dahulu jika ingin mengedit.'
                : 'Anda tidak memiliki akses untuk mengubah tempat ini.');
        }

        $data = $this->validasi($request, $tempat);

        DB::transaction(function () use ($request, $tempat, $data): void {
            $kolom = $this->kolomTempat($data);
            if ($request->user()->isAdmin()) {
                $kolom['user_id'] = $data['pemilik_id'] ?? null;
            }
            $tempat->update($kolom);
            $this->simpanJam($tempat, $data['jam'] ?? []);
        });

        $pesan = $tempat->status === 'terbit'
            ? 'Perubahan tersimpan dan langsung tayang.'
            : 'Perubahan tersimpan.';

        return redirect()->route('kelola.tempat.edit', $tempat)->with('success', $pesan);
    }

    /**
     * Draf boleh belum lengkap (FR-07.4). Tempat yang sudah tayang wajib lengkap.
     */
    private function validasi(Request $request, ?TempatMakan $tempat): array
    {
        $ketat = $tempat && in_array($tempat->status, ['terbit', 'disembunyikan'], true);
        $wajib = $ketat ? 'required' : 'nullable';

        $aturan = [
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'alamat' => [$wajib, 'string', 'max:500'],
            'google_maps_url' => [$wajib, 'string', 'max:2000', 'url', 'regex:'.TempatMakan::POLA_MAPS],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'no_telp' => ['nullable', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'jam' => ['array'],
            'jam.*.tutup_seharian' => ['nullable', 'boolean'],
            'jam.*.buka' => [$ketat ? 'required_unless:jam.*.tutup_seharian,1' : 'nullable', 'nullable', 'date_format:H:i'],
            'jam.*.tutup' => [$ketat ? 'required_unless:jam.*.tutup_seharian,1' : 'nullable', 'nullable', 'date_format:H:i'],
        ];

        if ($request->user()->isAdmin()) {
            $aturan['pemilik_id'] = ['nullable', Rule::exists('users', 'id')->where('role', 'pemilik_toko')];
        }

        return $request->validate($aturan, [
            'google_maps_url.regex' => 'Gunakan tautan Google Maps (google.com/maps, maps.app.goo.gl, atau goo.gl/maps).',
            'google_maps_url.url' => 'Tautan Google Maps tidak valid.',
            'latitude.between' => 'Latitude harus antara -90 dan 90.',
            'longitude.between' => 'Longitude harus antara -180 dan 180.',
            'latitude.required_with' => 'Isi latitude dan longitude bersamaan.',
            'longitude.required_with' => 'Isi latitude dan longitude bersamaan.',
            'no_telp.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, + atau -.',
            'jam.*.buka.required_unless' => 'Isi jam buka atau tandai tutup.',
            'jam.*.tutup.required_unless' => 'Isi jam tutup atau tandai tutup.',
            'jam.*.*.date_format' => 'Format jam HH:MM.',
        ], [
            'nama' => 'nama tempat', 'google_maps_url' => 'tautan Google Maps', 'no_telp' => 'nomor WhatsApp',
        ]);
    }

    private function kolomTempat(array $data): array
    {
        return [
            'nama' => $data['nama'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'alamat' => $data['alamat'] ?? null,
            'google_maps_url' => $data['google_maps_url'] ?? null,
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'no_telp' => $data['no_telp'] ?? null,
        ];
    }

    private function simpanJam(TempatMakan $tempat, array $jam): void
    {
        foreach (range(0, 6) as $hari) {
            $baris = $jam[$hari] ?? [];
            $tutup = (bool) ($baris['tutup_seharian'] ?? false);

            $tempat->jamBuka()->updateOrCreate(['hari' => $hari], [
                'tutup_seharian' => $tutup,
                'jam_buka' => $tutup ? null : ($baris['buka'] ?? null),
                'jam_tutup' => $tutup ? null : ($baris['tutup'] ?? null),
            ]);
        }
    }

    private function pemilikList(Request $request)
    {
        return $request->user()->isAdmin()
            ? User::where('role', 'pemilik_toko')->orderBy('name')->get(['id', 'name', 'email'])
            : collect();
    }
}
