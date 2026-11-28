<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     *
     * @var string
     */
    protected $table = 'menu';

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'tempat_makan_id',
        'kategori_id',
        'nama_menu',
        'harga',
        'deskripsi',
        'foto',
        'is_tersedia',
    ];

    /**
     * Tipe casting atribut.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'is_tersedia' => 'boolean',
        ];
    }

    /**
     * Tempat makan penyedia menu ini.
     */
    public function tempatMakan(): BelongsTo
    {
        return $this->belongsTo(TempatMakan::class, 'tempat_makan_id');
    }

    /**
     * Kategori makanan dari menu ini.
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * Rating yang diterima untuk menu ini.
     */
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class, 'menu_id');
    }

    /**
     * Rata-rata rating untuk menu ini (1.0 - 5.0).
     */
    public function averageRating(): float
    {
        return (float) round($this->ratings()->avg('rating') ?? 0, 1);
    }
}
