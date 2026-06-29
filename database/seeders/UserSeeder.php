<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin Rental.ly',
            'email' => 'admin@rentally.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567890',
            'address' => 'Jl. Admin No. 1, Jakarta',
            'role' => 'admin',
        ]);

        // Customer User
        User::create([
            'name' => 'Customer Test',
            'email' => 'customer@rentally.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567891',
            'address' => 'Jl. Customer No. 2, Jakarta',
            'role' => 'Customer', // Perhatikan huruf besar 'C' sesuai ENUM di database
        ]);

        // Optional: Customer tambahan
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567892',
            'address' => 'Jl. Merdeka No. 3, Bandung',
            'role' => 'Customer',
        ]);
    }
}