<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        Item::create([
            'name' => 'iPhone 15 Pro Max',
            'category_id' => 1,
            'description' => 'iPhone 15 Pro Max 256GB',
            'rental_price_per_day' => 150000,
            'deposit_amount' => 1000000,
            'stock' => 3,
        ]);

        Item::create([
            'name' => 'PlayStation 5',
            'category_id' => 2,
            'description' => 'PS5 Digital Edition',
            'rental_price_per_day' => 100000,
            'deposit_amount' => 500000,
            'stock' => 4,
        ]);

        Item::create([
            'name' => 'Sony A6400',
            'category_id' => 3,
            'description' => 'Mirrorless Sony A6400',
            'rental_price_per_day' => 200000,
            'deposit_amount' => 1500000,
            'stock' => 2,
        ]);
    }
}