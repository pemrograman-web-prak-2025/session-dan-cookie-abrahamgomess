<?php

namespace App\Policies;

use App\Models\Peminjaman;
use App\Models\User;

class PeminjamanPolicy
{
    public function view(User $user, Peminjaman $peminjaman): bool
    {
        return $user->isAdmin() || $user->id === $peminjaman->user_id;
    }

    public function update(User $user, Peminjaman $peminjaman): bool
    {
        return $user->isAdmin() || ($user->id === $peminjaman->user_id && $peminjaman->status === 'dipinjam');
    }

    public function return(User $user, Peminjaman $peminjaman): bool
    {
        return $user->isAdmin() || ($user->id === $peminjaman->user_id && $peminjaman->status === 'dipinjam');
    }

    public function approve(User $user, Peminjaman $peminjaman): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Peminjaman $peminjaman): bool
    {
        return $user->isAdmin();
    }
}
