<?php

namespace App\Http\Controllers\Kelola;

use App\Http\Controllers\Controller;
use App\Models\FotoTempat;
use App\Models\TempatMakan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;

/**
 * Unggah foto tempat & makanan (FR-07.3). Setiap file divalidasi sendiri:
 * file yang gagal tidak membatalkan file lain.
 */
class FotoController extends Controller
{
    public function store(Request $request, TempatMakan $tempat): JsonResponse|RedirectResponse
    {
        Gate::authorize('update', $tempat);

        $jenis = $request->input('jenis') === 'makanan' ? 'makanan' : 'tempat';
        $batas = $jenis === 'tempat' ? TempatMakan::MAKS_FOTO_TEMPAT : TempatMakan::MAKS_FOTO_MAKANAN;
        $files = $request->file('foto');
        $files = is_array($files) ? $files : array_filter([$files]);

        $disimpan = 0;
        $galat = [];
        $jumlah = $tempat->fotoTempat()->where('jenis', $jenis)->count();
        $urutan = (int) $tempat->fotoTempat()->max('urutan');

        if (! $files) {
            $galat[] = 'Pilih minimal satu foto.';
        }

        foreach ($files as $file) {
            $nama = $file->getClientOriginalName();

            if ($jumlah >= $batas) {
                $galat[] = "{$nama}: batas {$batas} foto {$jenis} sudah tercapai.";

                continue;
            }

            $v = Validator::make(['foto' => $file], [
                'foto' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            ], [
                'foto.mimes' => 'format harus JPG atau PNG.',
                'foto.max' => 'ukuran melebihi 2 MB.',
                'foto.uploaded' => 'gagal diunggah, coba lagi.',
            ]);

            if ($v->fails()) {
                $galat[] = "{$nama}: ".$v->errors()->first('foto');

                continue;
            }

            $tempat->fotoTempat()->create([
                'path' => $file->store('foto-tempat', 'public'),
                'jenis' => $jenis,
                'urutan' => ++$urutan,
            ]);
            $jumlah++;
            $disimpan++;
        }

        if ($request->expectsJson()) {
            return response()->json(['disimpan' => $disimpan, 'galat' => $galat], $galat && ! $disimpan ? 422 : 200);
        }

        $redirect = redirect()->to(route('kelola.tempat.edit', $tempat).'#foto');
        if ($disimpan) {
            $redirect->with('success', "{$disimpan} foto berhasil diunggah.");
        }

        return $galat ? $redirect->with('error', implode(' ', $galat)) : $redirect;
    }

    /** Jadikan foto utama (urutan pertama). */
    public function utama(TempatMakan $tempat, FotoTempat $foto): RedirectResponse
    {
        Gate::authorize('update', $tempat);
        abort_unless($foto->tempat_makan_id === $tempat->id, 404);

        $tempat->fotoTempat()->where('id', '!=', $foto->id)->increment('urutan');
        $foto->update(['urutan' => 0, 'jenis' => 'tempat']);

        return redirect()->to(route('kelola.tempat.edit', $tempat).'#foto')->with('success', 'Foto utama diperbarui.');
    }

    public function destroy(TempatMakan $tempat, FotoTempat $foto): RedirectResponse
    {
        Gate::authorize('update', $tempat);
        abort_unless($foto->tempat_makan_id === $tempat->id, 404);

        $sisaFotoTempat = $tempat->fotoTempat()->where('jenis', 'tempat')->count();
        if ($tempat->status === 'terbit' && $foto->jenis === 'tempat' && $sisaFotoTempat <= 1) {
            return redirect()->to(route('kelola.tempat.edit', $tempat).'#foto')
                ->with('error', 'Tempat yang sudah terbit harus memiliki minimal 1 foto tempat. Unggah foto lain dulu.');
        }

        $foto->delete();

        return redirect()->to(route('kelola.tempat.edit', $tempat).'#foto')->with('success', 'Foto dihapus.');
    }
}
