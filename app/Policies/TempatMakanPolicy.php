<?php

namespace App\Policies;

use App\Models\TempatMakan;
use App\Models\User;

class TempatMakanPolicy
{
    public function view(User $user, TempatMakan $tempat): bool
    {
        return $user->isAdmin() || ($user->isPemilikToko() && $tempat->user_id === $user->id);
    }

    /**
     * Pemilik hanya mengubah data miliknya dan tidak saat status Menunggu (OQ-8),
     * supaya admin selalu menyetujui versi yang ia periksa.
     */
    public function update(User $user, TempatMakan $tempat): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isPemilikToko()
            && $tempat->user_id === $user->id
            && $tempat->status !== 'menunggu';
    }
}
