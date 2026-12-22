<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class FotoTempat extends Model
{
    protected $table = 'foto_tempat';

    protected $fillable = ['tempat_makan_id', 'path', 'jenis', 'urutan'];

    protected function casts(): array
    {
        return ['urutan' => 'integer'];
    }

    protected static function booted(): void
    {
        static::deleted(function (FotoTempat $foto): void {
            if (! str_starts_with($foto->path, 'http')) {
                Storage::disk('public')->delete($foto->path);
            }
        });
    }

    public function tempatMakan(): BelongsTo
    {
        return $this->belongsTo(TempatMakan::class, 'tempat_makan_id');
    }

    public function getUrlAttribute(): ?string
    {
        return foto_url($this->path);
    }
}
