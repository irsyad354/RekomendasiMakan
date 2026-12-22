<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Menu extends Model
{
    protected $table = 'menu';

    protected $fillable = [
        'tempat_makan_id', 'kategori_id', 'nama_menu', 'harga', 'deskripsi', 'foto', 'is_tersedia',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'is_tersedia' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // FR-08.4: setiap perubahan menu memperbarui tanggal "diperbarui" pada tempat.
        $sentuh = function (Menu $menu): void {
            TempatMakan::whereKey($menu->tempat_makan_id)->update(['menu_diperbarui_pada' => now()]);
        };

        static::saved($sentuh);
        static::deleted(function (Menu $menu) use ($sentuh): void {
            $sentuh($menu);
            if ($menu->foto && ! str_starts_with($menu->foto, 'http')) {
                Storage::disk('public')->delete($menu->foto);
            }
        });
    }

    public function tempatMakan(): BelongsTo
    {
        return $this->belongsTo(TempatMakan::class, 'tempat_makan_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class, 'menu_id');
    }

    public function getFotoUrlAttribute(): ?string
    {
        return foto_url($this->foto);
    }
}
