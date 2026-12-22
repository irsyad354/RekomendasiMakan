<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\HomeController;
use App\Models\Pengajuan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Pemeriksaan pengajuan (F-11).
 */
class PengajuanController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab') === 'riwayat' ? 'riwayat' : 'menunggu';

        $query = Pengajuan::with(['tempatMakan', 'pengaju', 'pemeriksa']);
        $pengajuanList = $tab === 'menunggu'
            ? $query->where('status', 'menunggu')->oldest()->paginate(20)
            : $query->where('status', '!=', 'menunggu')->latest('updated_at')->paginate(20);

        $jumlahMenunggu = Pengajuan::where('status', 'menunggu')->count();

        return view('admin.pengajuan.index', compact('pengajuanList', 'tab', 'jumlahMenunggu'));
    }

    public function show(Pengajuan $pengajuan): View
    {
        $pengajuan->load(['tempatMakan', 'pengaju', 'pemeriksa']);
        abort_unless($pengajuan->tempatMakan, 404);

        $riwayat = $pengajuan->tempatMakan->pengajuan()->with('pemeriksa')->get();

        return view('admin.pengajuan.show', [
            'pengajuan' => $pengajuan,
            'riwayat' => $riwayat,
            ...HomeController::dataDetail($pengajuan->tempatMakan),
        ]);
    }

    public function setujui(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        return $this->putuskan($request, $pengajuan, 'disetujui');
    }

    public function tolak(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        $request->validate(
            ['alasan_penolakan' => ['required', 'string', 'min:10', 'max:1000']],
            ['alasan_penolakan.min' => 'Alasan penolakan minimal 10 karakter agar pemilik tahu apa yang harus diperbaiki.'],
            ['alasan_penolakan' => 'alasan penolakan'],
        );

        return $this->putuskan($request, $pengajuan, 'ditolak');
    }

    /**
     * Keputusan dikunci per baris: keputusan pertama berlaku (FR-11.4).
     */
    private function putuskan(Request $request, Pengajuan $pengajuan, string $keputusan): RedirectResponse
    {
        return DB::transaction(function () use ($request, $pengajuan, $keputusan) {
            $p = Pengajuan::lockForUpdate()->findOrFail($pengajuan->id);

            if ($p->status !== 'menunggu') {
                return redirect()->route('admin.pengajuan.show', $p)
                    ->with('warning', 'Pengajuan ini sudah diproses sebelumnya.');
            }

            $p->update([
                'status' => $keputusan,
                'alasan_penolakan' => $keputusan === 'ditolak' ? $request->input('alasan_penolakan') : null,
                'diperiksa_oleh' => $request->user()->id,
                'diperiksa_pada' => now(),
            ]);

            $tempat = $p->tempatMakan()->lockForUpdate()->first();
            if ($keputusan === 'disetujui') {
                $tempat->update(['status' => 'terbit', 'diterbitkan_pada' => $tempat->diterbitkan_pada ?? now()]);
                $pesan = '"'.$tempat->nama.'" disetujui dan sekarang tayang.';
            } else {
                $tempat->update(['status' => 'ditolak']);
                $pesan = '"'.$tempat->nama.'" ditolak. Alasan sudah dikirim ke pemilik.';
            }

            return redirect()->route('admin.pengajuan.index')->with('success', $pesan);
        });
    }
}
