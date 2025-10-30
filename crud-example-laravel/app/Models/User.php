<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Check if user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is a regular user.
     */
    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    /**
     * Get all peminjamans created by this user.
     */
    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'user_id');
    }

    /**
     * Get all items created by this user (for admins).
     */
    public function createdItems(): HasMany
    {
        return $this->hasMany(Item::class, 'created_by');
    }

    /**
     * Get all peminjamans approved by this admin.
     */
    public function approvedPeminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'approved_by');
    }

    /**
     * Get active peminjamans (currently borrowed).
     */
    public function activePeminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'user_id')
            ->where('status', 'dipinjam');
    }

    /**
     * Get overdue peminjamans.
     */
    public function overduePeminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'user_id')
            ->where('status', 'dipinjam')
            ->where('tanggal_kembali_rencana', '<', now()->toDateString());
    }
}