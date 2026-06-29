<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'ktp_verified_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('ktp_verified_at')->nullable()->after('ktp_image');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'ktp_verified_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('ktp_verified_at');
            });
        }
    }
};