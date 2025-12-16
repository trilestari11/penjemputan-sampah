<?php

namespace App\Policies;

use App\Models\Penjemputan;
use App\Models\User;

class PenjemputanPolicy
{
    public function view(User $user, Penjemputan $penjemputan): bool
    {
        if ($user->role === 'admin') return true;
        if ($user->role === 'petugas') return true;
        if ($user->role === 'warga') {
            return $penjemputan->warga && $penjemputan->warga->user_id === $user->id;
        }
        return false;
    }

    public function update(User $user, Penjemputan $penjemputan): bool
    {
        if ($user->role === 'admin') return true;
        if ($user->role === 'warga') {
            return $penjemputan->warga && $penjemputan->warga->user_id === $user->id && $penjemputan->status === 'menunggu';
        }
        return false;
    }

    public function assign(User $user): bool
    {
        return $user->role === 'admin';
    }
}
