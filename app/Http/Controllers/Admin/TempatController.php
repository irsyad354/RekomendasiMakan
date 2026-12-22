<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TempatMakan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Kelola semua tempat (F-12). Form tambah/ubah memakai Kelola\TempatController.
 */
class TempatController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $q = trim((string) $request->query('q', ''));

        $query = TempatMakan::with(['pemilik', 'fotoUtama'])->withCount('menu')->latest('updated_at');

        if ($status === 'tanpa-pemilik') {
            $query->whereNull('user_id');
        } elseif (array_key_exists((string) $status, TempatMakan::STATUS_LABEL)) {
            $query->where('status', $status);
        }

        if ($q !== '') {
            $query->where(fn ($w) => $w->where('nama', 'like', "%{$q}%")->orWhere('alamat', 'like', "%{$q}%"));
        }

        $hitung = TempatMakan::selectRaw('status, count(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status');

        return view('admin.tempat.index', [
            'tempatList' => $query->paginate(20)->withQueryString(),
            'status' => $status,
            'q' => $q,
            'hitung' => $hitung,
        ]);
    }

    /** Terbitkan langsung (data awal admin) atau terbitkan kembali tempat tersembunyi. */
    public function terbitkan(TempatMakan $tempat): RedirectResponse
    {
        if ($tempat->status === 'menunggu') {
            return back()->with('error', 'Tempat ini sedang menunggu pemeriksaan. Gunakan menu Pengajuan untuk menyetujui.');
        }

        $kurang = $tempat->kekurangan();
        if ($kurang) {
            return back()->with('error', 'Belum bisa diterbitkan. Lengkapi: '.implode(', ', $kurang).'.');
        }

        $tempat->update(['status' => 'terbit', 'diterbitkan_pada' => $tempat->diterbitkan_pada ?? now()]);

        return back()->with('success', '"'.$tempat->nama.'" sekarang tayang.');
    }

    public function sembunyikan(TempatMakan $tempat): RedirectResponse
    {
        if ($tempat->status !== 'terbit') {
            return back()->with('error', 'Hanya tempat berstatus Terbit yang bisa disembunyikan.');
        }

        $tempat->update(['status' => 'disembunyikan']);

        return back()->with('success', '"'.$tempat->nama.'" disembunyikan dari publik.');
    }

    public function destroy(TempatMakan $tempat): RedirectResponse
    {
        $nama = $tempat->nama;
        $tempat->delete();

        return redirect()->route('admin.tempat.index')->with('success', '"'.$nama.'" dihapus permanen.');
    }
}
