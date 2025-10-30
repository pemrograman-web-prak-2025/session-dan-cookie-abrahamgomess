<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'code',
        'category',
        'quantity',
        'available_quantity',
        'location',
        'status',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'quantity' => 'integer',
        'available_quantity' => 'integer',
    ];

    /**
     * Get the user who created the item.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all peminjamans for this item.
     */
    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'item_id');
    }

    /**
     * Check if item is available for borrowing.
     */
    public function isAvailable(): bool
    {
        return $this->status === 'tersedia' && $this->available_quantity > 0;
    }

    /**
     * Get category label in Indonesian.
     */
    public function getCategoryLabelAttribute(): string
    {
        $categories = [
            'elektronik' => 'Elektronik',
            'furniture' => 'Furniture',
            'alat_tulis' => 'Alat Tulis',
            'lainnya' => 'Lainnya',
        ];

        return $categories[$this->category] ?? 'Lainnya';
    }

    /**
     * Get status label in Indonesian.
     */
    public function getStatusLabelAttribute(): string
    {
        $statuses = [
            'tersedia' => 'Tersedia',
            'rusak' => 'Rusak',
            'hilang' => 'Hilang',
        ];

        return $statuses[$this->status] ?? 'Tidak Diketahui';
    }

    /**
     * Get status badge color.
     */
    public function getStatusBadgeAttribute(): string
    {
        $badges = [
            'tersedia' => 'success',
            'rusak' => 'warning',
            'hilang' => 'danger',
        ];

        return $badges[$this->status] ?? 'secondary';
    }
}