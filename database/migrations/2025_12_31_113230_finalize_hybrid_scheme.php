<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Buat Tabel Paket Langganan (Agar Admin bisa Edit Harga)
        if (!Schema::hasTable('subscription_plans')) {
            Schema::create('subscription_plans', function (Blueprint $table) {
                $table->id();
                $table->string('name');         // Basic, Entrepreneur, etc
                $table->string('slug')->unique();
                $table->decimal('price', 15, 2);
                $table->integer('duration_days')->default(30);
                $table->text('description')->nullable();
                $table->json('features')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            // Seeding Data Awal (PENTING AGAR TIDAK KOSONG)
            DB::table('subscription_plans')->insert([
                ['name' => 'Basic', 'slug' => 'basic', 'price' => 0, 'features' => '[]', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Entrepreneur', 'slug' => 'entrepreneur', 'price' => 159000, 'features' => '[]', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Professional', 'slug' => 'professional', 'price' => 299000, 'features' => '[]', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // 2. Perbaiki Tabel Orders (Agar Support Beli Satuan/Cart)
        Schema::table('orders', function (Blueprint $table) {
            // Ubah kolom package agar BISA NULL (untuk pembelian cart) dan jadi String
            // Kita gunakan DB::statement karena mengubah ENUM ke VARCHAR nullable sering bermasalah di Schema Builder biasa
            DB::statement("ALTER TABLE orders MODIFY COLUMN package VARCHAR(255) NULL");
        });

        // 3. Bersihkan Redundansi di Tabel SoundEffect (Opsional, agar rapi)
        if (Schema::hasColumn('sound_effects', 'analysis_status')) {
            Schema::table('sound_effects', function (Blueprint $table) {
                $table->dropColumn('analysis_status');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};