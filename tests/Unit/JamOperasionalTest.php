<?php

namespace Tests\Unit;

use App\Models\JamBuka;
use App\Support\JamOperasional;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class JamOperasionalTest extends TestCase
{
    private function jadwal(?string $buka, ?string $tutup, array $libur = [])
    {
        return collect(range(0, 6))->map(fn ($h) => new JamBuka([
            'hari' => $h,
            'jam_buka' => in_array($h, $libur, true) ? null : $buka,
            'jam_tutup' => in_array($h, $libur, true) ? null : $tutup,
            'tutup_seharian' => in_array($h, $libur, true),
        ]));
    }

    public function test_jam_biasa(): void
    {
        $j = $this->jadwal('08:00:00', '21:00:00');
        // 2026-11-30 adalah Senin
        $this->assertTrue(JamOperasional::bukaPada($j, Carbon::parse('2026-11-30 12:00')));
        $this->assertFalse(JamOperasional::bukaPada($j, Carbon::parse('2026-11-30 07:59')));
        $this->assertFalse(JamOperasional::bukaPada($j, Carbon::parse('2026-11-30 21:00')));
    }

    public function test_tutup_seharian(): void
    {
        $j = $this->jadwal('08:00:00', '21:00:00', [0]);
        $this->assertFalse(JamOperasional::bukaPada($j, Carbon::parse('2026-11-30 12:00')));
        $this->assertTrue(JamOperasional::bukaPada($j, Carbon::parse('2026-12-01 12:00')));
    }

    public function test_lewat_tengah_malam(): void
    {
        $j = $this->jadwal('15:00:00', '01:00:00', [1]);
        $this->assertTrue(JamOperasional::bukaPada($j, Carbon::parse('2026-11-30 23:30')));
        // Selasa 00:30: sisa jam buka Senin, walau Selasa libur
        $this->assertTrue(JamOperasional::bukaPada($j, Carbon::parse('2026-12-01 00:30')));
        $this->assertFalse(JamOperasional::bukaPada($j, Carbon::parse('2026-12-01 01:30')));
        $this->assertFalse(JamOperasional::bukaPada($j, Carbon::parse('2026-11-30 14:00')));
    }

    public function test_jadwal_kosong_tidak_diketahui(): void
    {
        $this->assertNull(JamOperasional::bukaPada(collect(), Carbon::now()));
    }
}
