<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'description',
    ];

    // Auto-generate slug dari name
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    // Relasi ke items
    public function items()
    {
        return $this->hasMany(Item::class);
    }

    // Count items dalam kategori ini
    public function getItemsCountAttribute()
    {
        return $this->items()->count();
    }
}