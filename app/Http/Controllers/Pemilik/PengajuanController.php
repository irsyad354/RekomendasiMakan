<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\TempatMakan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Kirim pengajuan, tarik, dan ajukan ulang (F-09).
 */
class PengajuanController extends Controller
{
    public function ajukan(Request $request, TempatMakan $tempat): RedirectResponse
    {
        abort_unless($tempat->user_id === $request->user()->id, 403);

        return DB::transaction(function () use ($request, $tempat) {
            $tempat = TempatMakan::lockForUpdate()->findOrFail($tempat->id);

            if (! in_array($tempat->status, ['draft', 'ditolak'], true)) {
                return $this->kembali($tempat)->with('error', 'Tempat ini tidak bisa diajukan pada status '.$tempat->status_label.'.');
            }

            $kurang = $tempat->kekurangan();
            if ($kurang) {
                return $this->kembali($tempat)->with('error', 'Lengkapi dulu: '.implode(', ', $kurang).'.');
            }

            Pengajuan::create([
                'tempat_makan_id' => $tempat->id,
                'user_id' => $request->user()->id,
                'status' => 'menunggu',
            ]);
            $tempat->update(['status' => 'menunggu']);

            return $this->kembali($tempat)->with('success', 'Pengajuan terkirim. Admin akan memeriksa data Anda.');
        });
    }

    /** Tarik pengajuan yang masih menunggu agar data bisa diedit lagi (OQ-8). */
    public function tarik(Request $request, TempatMakan $tempat): RedirectResponse
    {
        abort_unless($tempat->user_id === $request->user()->id, 403);

        return DB::transaction(function () use ($tempat) {
            $tempat = TempatMakan::lockForUpdate()->findOrFail($tempat->id);
            $pengajuan = $tempat->pengajuan()->where('status', 'menunggu')->lockForUpdate()->first();

            if ($tempat->status !== 'menunggu' || ! $pengajuan) {
                return $this->kembali($tempat)->with('error', 'Pengajuan ini sudah diproses admin.');
            }

            $pengajuan->update(['status' => 'ditarik']);
            $tempat->update(['status' => 'draft']);

            return $this->kembali($tempat)->with('success', 'Pengajuan ditarik. Data kembali menjadi Draf dan bisa diedit.');
        });
    }

    private function kembali(TempatMakan $tempat): RedirectResponse
    {
        return redirect()->to(route('kelola.tempat.edit', $tempat).'#pengajuan');
    }
}
