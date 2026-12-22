<?php

namespace App\Support;

use App\Models\JamBuka;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Menghitung status buka/tutup berdasarkan jam operasional per hari (WIB).
 * Hari: 0 = Senin ... 6 = Minggu. Jam tutup <= jam buka berarti buka lewat tengah malam.
 */
class JamOperasional
{
    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    public static function indeksHari(CarbonInterface $waktu): int
    {
        return $waktu->dayOfWeekIso - 1;
    }

    /**
     * @param  Collection<int, JamBuka>  $jadwal
     * @return bool|null null jika jadwal belum lengkap.
     */
    public static function bukaPada(Collection $jadwal, CarbonInterface $waktu): ?bool
    {
        if ($jadwal->isEmpty()) {
            return null;
        }

        $perHari = $jadwal->keyBy('hari');
        $hariIni = self::indeksHari($waktu);
        $kemarin = ($hariIni + 6) % 7;
        $menit = $waktu->hour * 60 + $waktu->minute;

        // Sisa jam buka dari kemarin yang melewati tengah malam.
        $jk = $perHari->get($kemarin);
        if ($jk && ! $jk->tutup_seharian && $jk->jam_buka && $jk->jam_tutup) {
            [$b, $t] = [self::keMenit($jk->jam_buka), self::keMenit($jk->jam_tutup)];
            if ($t <= $b && $menit < $t) {
                return true;
            }
        }

        $j = $perHari->get($hariIni);
        if (! $j || $j->tutup_seharian || ! $j->jam_buka || ! $j->jam_tutup) {
            return $j ? false : null;
        }

        [$b, $t] = [self::keMenit($j->jam_buka), self::keMenit($j->jam_tutup)];

        if ($t > $b) {
            return $menit >= $b && $menit < $t;
        }

        return $menit >= $b; // buka lewat tengah malam
    }

    public static function keMenit(string $jam): int
    {
        [$h, $m] = array_map('intval', explode(':', $jam));

        return $h * 60 + $m;
    }

    public static function format(?string $jam): string
    {
        return $jam ? substr($jam, 0, 5) : '-';
    }
}
