<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'name',
        'category_id',  // Ganti dari 'category' jadi 'category_id'
        'description',
        'rental_price_per_day',
        'deposit_amount',
        'image',
        'stock',
    ];

    protected $casts = [
        'rental_price_per_day' => 'decimal:2',
        'deposit_amount' => 'decimal:2',
    ];

    // Relasi ke bookings
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Relasi ke category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Check apakah item tersedia
    public function isAvailable(): bool
    {
        return $this->stock > 0;
    }

    // Scope untuk filter kategori
    public function scopeCategory($query, $categoryId)
    {
        if ($categoryId) {
            return $query->where('category_id', $categoryId);
        }
        return $query;
    }

    // Scope untuk search
    public function scopeSearch($query, $search)
    {
        if ($search) {
            return $query->where('name', 'like', '%' . $search . '%');
        }
        return $query;
    }
}