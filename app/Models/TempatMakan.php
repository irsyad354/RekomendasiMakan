<?php

namespace App\Models;

use App\Support\JamOperasional;
use App\Support\Kampus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class TempatMakan extends Model
{
    protected $table = 'tempat_makan';

    public const STATUS_LABEL = [
        'draft' => 'Draf',
        'menunggu' => 'Menunggu',
        'terbit' => 'Terbit',
        'ditolak' => 'Ditolak',
        'disembunyikan' => 'Disembunyikan',
    ];

    public const MAKS_FOTO_TEMPAT = 5;

    public const MAKS_FOTO_MAKANAN = 10;

    /** Pola domain Google Maps yang diterima (FR-07.2). */
    public const POLA_MAPS = '#^https?://((www\.)?google\.[a-z.]+/maps|maps\.google\.[a-z.]+|maps\.app\.goo\.gl|goo\.gl/maps)(/|\?|$)#i';

    protected $fillable = [
        'user_id', 'nama', 'slug', 'deskripsi', 'alamat', 'google_maps_url', 'latitude', 'longitude', 'no_telp',
        'status', 'menu_diperbarui_pada', 'diterbitkan_pada',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'menu_diperbarui_pada' => 'datetime',
            'diterbitkan_pada' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (TempatMakan $tempat): void {
            $tempat->slug ??= static::slugUnik($tempat->nama);
        });

        static::created(function (TempatMakan $tempat): void {
            if ($tempat->jamBuka()->doesntExist()) {
                foreach (range(0, 6) as $hari) {
                    $tempat->jamBuka()->create(['hari' => $hari]);
                }
            }
        });

        // Hapus file foto lokal ikut terhapus (relasi DB dihapus lewat cascade).
        static::deleting(function (TempatMakan $tempat): void {
            $tempat->fotoTempat->each->delete();
            $tempat->menu->each->delete();
        });
    }

    public static function slugUnik(string $nama): string
    {
        $dasar = Str::slug($nama) ?: 'tempat';
        $slug = $dasar;
        $i = 2;
        while (static::where('slug', $slug)->exists()) {
            $slug = $dasar.'-'.$i++;
        }

        return $slug;
    }

    public function scopeTerbit(Builder $query): Builder
    {
        return $query->where('status', 'terbit');
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function menu(): HasMany
    {
        return $this->hasMany(Menu::class, 'tempat_makan_id');
    }

    public function jamBuka(): HasMany
    {
        return $this->hasMany(JamBuka::class, 'tempat_makan_id')->orderBy('hari');
    }

    public function fotoTempat(): HasMany
    {
        return $this->hasMany(FotoTempat::class, 'tempat_makan_id')->orderBy('urutan')->orderBy('id');
    }

    public function fotoUtama(): HasOne
    {
        return $this->hasOne(FotoTempat::class, 'tempat_makan_id')
            ->where('jenis', 'tempat')
            ->orderBy('urutan')
            ->orderBy('id');
    }

    public function pengajuan(): HasMany
    {
        return $this->hasMany(Pengajuan::class, 'tempat_makan_id')->latest('id');
    }

    public function pengajuanTerakhir(): HasOne
    {
        return $this->hasOne(Pengajuan::class, 'tempat_makan_id')->latestOfMany();
    }

    public function ratings(): HasManyThrough
    {
        return $this->hasManyThrough(Rating::class, Menu::class, 'tempat_makan_id', 'menu_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABEL[$this->status] ?? $this->status;
    }

    /** Tautan Maps, dengan fallback pencarian dari nama + alamat (FR-05.2). */
    public function getMapsUrlAttribute(): string
    {
        if ($this->google_maps_url) {
            return $this->google_maps_url;
        }

        return 'https://www.google.com/maps/search/?api=1&query='.urlencode(trim($this->nama.' '.$this->alamat));
    }

    public function getPunyaKoordinatAttribute(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }

    /** Jarak garis lurus dari kampus (km), null jika belum dipetakan. */
    public function jarakKampusKm(): ?float
    {
        return $this->punya_koordinat ? Kampus::jarakKm($this->latitude, $this->longitude) : null;
    }

    /** Tautan rute Google Maps menuju titik pin. */
    public function getRuteUrlAttribute(): ?string
    {
        return $this->punya_koordinat
            ? 'https://www.google.com/maps/dir/?api=1&destination='.$this->latitude.','.$this->longitude
            : null;
    }

    /**
     * Data satu pin untuk peta JajanYuk.
     *
     * @return array<string, mixed>
     */
    public function keDataPeta(?int $hargaMin = null, ?int $hargaMax = null): array
    {
        return [
            'slug' => $this->slug,
            'nama' => $this->nama,
            'alamat' => $this->alamat,
            'lat' => $this->latitude,
            'lng' => $this->longitude,
            'foto' => $this->fotoUtama?->url,
            'hargaMin' => $hargaMin ?? $this->menu_min_harga,
            'hargaMax' => $hargaMax ?? $this->menu_max_harga,
            'buka' => $this->isBukaSekarang(),
            'jarak' => round($this->jarakKampusKm() ?? 0, 2),
            'url' => route('tempat.show', $this->slug),
            'rute' => $this->rute_url,
        ];
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        if (! $this->no_telp) {
            return null;
        }

        $nomor = preg_replace('/\D/', '', $this->no_telp);
        if (str_starts_with($nomor, '0')) {
            $nomor = '62'.substr($nomor, 1);
        }

        return 'https://wa.me/'.$nomor;
    }

    public function isBukaSekarang(): ?bool
    {
        return JamOperasional::bukaPada($this->jamBuka, now('Asia/Jakarta'));
    }

    public function jamHariIni(): ?JamBuka
    {
        return $this->jamBuka->firstWhere('hari', JamOperasional::indeksHari(now('Asia/Jakarta')));
    }

    /**
     * Daftar kekurangan data sebelum boleh diajukan/diterbitkan (FR-09.1, OQ-9).
     *
     * @return list<string>
     */
    public function kekurangan(): array
    {
        $kurang = [];

        if (blank($this->nama)) {
            $kurang[] = 'Nama tempat';
        }
        if (blank($this->alamat)) {
            $kurang[] = 'Alamat';
        }
        if (blank($this->google_maps_url) || ! preg_match(self::POLA_MAPS, $this->google_maps_url)) {
            $kurang[] = 'Tautan Google Maps yang valid';
        }

        $jam = $this->jamBuka;
        if ($jam->count() < 7 || $jam->contains(fn (JamBuka $j) => ! $j->lengkap)) {
            $kurang[] = 'Jam buka untuk 7 hari';
        }
        if ($this->fotoTempat->where('jenis', 'tempat')->isEmpty()) {
            $kurang[] = 'Minimal 1 foto tempat';
        }
        if ($this->menu->isEmpty()) {
            $kurang[] = 'Minimal 1 menu';
        }

        return $kurang;
    }
}
