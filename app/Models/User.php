<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'no_telp'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Tempat makan yang dimiliki oleh user (pemilik toko).
     */
    public function tempatMakan(): HasMany
    {
        return $this->hasMany(TempatMakan::class, 'user_id');
    }

    /**
     * Rating yang diberikan oleh user (customer).
     */
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class, 'user_id');
    }

    /**
     * Pengajuan tempat makan yang diajukan oleh user.
     */
    public function pengajuan(): HasMany
    {
        return $this->hasMany(Pengajuan::class, 'user_id');
    }

    /**
     * Cek apakah user memiliki peran Admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Cek apakah user memiliki peran Pemilik Toko.
     */
    public function isPemilikToko(): bool
    {
        return $this->role === 'pemilik_toko';
    }

    /**
     * Cek apakah user memiliki peran Customer.
     */
    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }
}
