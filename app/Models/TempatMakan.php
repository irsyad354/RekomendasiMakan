<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TempatMakan extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     *
     * @var string
     */
    protected $table = 'tempat_makan';

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'nama',
        'slug',
        'deskripsi',
        'alamat',
        'google_maps_url',
        'status_publikasi',
        'alasan_penolakan',
    ];

    /**
     * Pemilik tempat makan (User dengan role pemilik_toko).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Seluruh menu yang dimiliki tempat makan ini.
     */
    public function menu(): HasMany
    {
        return $this->hasMany(Menu::class, 'tempat_makan_id');
    }

    /**
     * Jadwal jam operasional tempat makan.
     */
    public function jamBuka(): HasMany
    {
        return $this->hasMany(JamBuka::class, 'tempat_makan_id');
    }

    /**
     * Galeri foto tempat makan.
     */
    public function fotoTempat(): HasMany
    {
        return $this->hasMany(FotoTempat::class, 'tempat_makan_id');
    }

    /**
     * Foto utama tempat makan.
     */
    public function fotoUtama(): HasOne
    {
        return $this->hasOne(FotoTempat::class, 'tempat_makan_id')->where('is_utama', true);
    }

    /**
     * Riwayat pengajuan verifikasi tempat makan.
     */
    public function pengajuan(): HasMany
    {
        return $this->hasMany(Pengajuan::class, 'tempat_makan_id');
    }

    /**
     * Status apakah tempat makan sudah diterbitkan secara publik.
     */
    public function isTerbit(): bool
    {
        return $this->status_publikasi === 'terbit';
    }
}
