<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah nilai 'paid' dan 'cancelled' ke ENUM status
        DB::statement("ALTER TABLE bookings MODIFY COLUMN status ENUM(
            'pending',
            'paid',
            'active',
            'returned',
            'completed',
            'cancelled',
            'expired'
        ) NOT NULL DEFAULT 'pending'");

        // Cek juga payment_status — sesuaikan kalau perlu
        DB::statement("ALTER TABLE bookings MODIFY COLUMN payment_status ENUM(
            'unpaid',
            'pending',
            'settlement',
            'verified',
            'failed',
            'challenge'
        ) NOT NULL DEFAULT 'unpaid'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE bookings MODIFY COLUMN status ENUM(
            'pending',
            'active',
            'returned',
            'completed'
        ) NOT NULL DEFAULT 'pending'");

        DB::statement("ALTER TABLE bookings MODIFY COLUMN payment_status ENUM(
            'unpaid',
            'pending',
            'settlement'
        ) NOT NULL DEFAULT 'unpaid'");
    }
};