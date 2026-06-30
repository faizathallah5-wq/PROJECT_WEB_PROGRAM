<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Item extends Model
{
    protected $fillable = [
        'name',
        'category_id',
        'description',
        'rental_price_per_day',
        'image',
        'stock',
    ];

    protected $casts = [
        'rental_price_per_day' => 'decimal:2',
    ];

    // Relasi ke bookings
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // Relasi ke category
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Check apakah item tersedia
    public function isAvailable(): bool
    {
        return $this->stock > 0;
    }

    // Scope untuk filter kategori
    public function scopeCategory(Builder $query, ?int $categoryId): Builder
    {
        if ($categoryId) {
            return $query->where('category_id', $categoryId);
        }
        return $query;
    }

    // Scope untuk search
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if ($search) {
            return $query->where('name', 'like', '%' . $search . '%');
        }
        return $query;
    }
}