<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Buat tabel categories
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon')->nullable(); // Untuk ikon FontAwesome
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Tambah kolom category_id di tabel items
        Schema::table('items', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id')->after('name')->nullable();
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
        });

        // Migrasi data dari ENUM ke tabel categories
        $categories = [
            ['name' => 'iPhone', 'slug' => 'iphone', 'icon' => 'fa-mobile-alt', 'description' => 'Smartphone Apple iPhone'],
            ['name' => 'PlayStation', 'slug' => 'ps', 'icon' => 'fa-gamepad', 'description' => 'Konsol game PlayStation'],
            ['name' => 'Kamera', 'slug' => 'kamera', 'icon' => 'fa-camera', 'description' => 'Kamera dan aksesoris fotografi'],
        ];

        foreach ($categories as $category) {
            $id = DB::table('categories')->insertGetId($category);
            
            // Update items yang memiliki category ENUM ini
            DB::table('items')
                ->where('category', $category['slug'])
                ->update(['category_id' => $id]);
        }

        // Hapus kolom category ENUM
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }

    public function down(): void
    {
        // Tambah kembali kolom category ENUM
        Schema::table('items', function (Blueprint $table) {
            $table->enum('category', ['iphone', 'ps', 'kamera'])->after('name')->nullable();
        });

        // Migrasi data kembali
        $categories = DB::table('categories')->get();
        foreach ($categories as $category) {
            DB::table('items')
                ->where('category_id', $category->id)
                ->update(['category' => $category->slug]);
        }

        // Hapus foreign key dan kolom category_id
        Schema::table('items', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });

        // Hapus tabel categories
        Schema::dropIfExists('categories');
    }
};