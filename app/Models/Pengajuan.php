<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengajuan extends Model
{
    protected $table = 'pengajuan';

    protected $fillable = [
        'tempat_makan_id', 'user_id', 'status', 'alasan_penolakan', 'diperiksa_oleh', 'diperiksa_pada',
    ];

    protected function casts(): array
    {
        return ['diperiksa_pada' => 'datetime'];
    }

    public function tempatMakan(): BelongsTo
    {
        return $this->belongsTo(TempatMakan::class, 'tempat_makan_id');
    }

    public function pengaju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pemeriksa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diperiksa_oleh');
    }
}
