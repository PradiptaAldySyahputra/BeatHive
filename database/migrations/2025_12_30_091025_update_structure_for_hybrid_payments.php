<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Update tabel orders agar fleksibel (bisa langganan atau beli putus)
        Schema::table('orders', function (Blueprint $table) {
            // Ubah kolom 'package' agar boleh NULL (karena beli satuan tidak ada paketnya)
            // Menggunakan string agar fleksibel jika enum bermasalah di database tertentu
            $table->string('package')->nullable()->change(); 
            
            // Tambahkan kolom 'type' untuk membedakan transaksi
            if (!Schema::hasColumn('orders', 'type')) {
                $table->enum('type', ['subscription', 'purchase'])
                      ->default('subscription')
                      ->after('order_id');
            }
        });

        // 2. Buat tabel order_items untuk mencatat detail item yang dibeli
        if (!Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table) {
                $table->id();
                
                // Relasi ke Order Utama
                $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
                
                // Relasi ke Item (Track ATAU SFX) - Boleh Null salah satu
                $table->foreignId('track_id')->nullable()->constrained('tracks')->onDelete('cascade');
                $table->foreignId('sound_effect_id')->nullable()->constrained('sound_effects')->onDelete('cascade');
                
                // Relasi ke Lisensi (Harga saat beli)
                $table->foreignId('sound_license_id')->constrained('sound_licenses')->onDelete('cascade');
                
                $table->decimal('price', 15, 2);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
        
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'type')) {
                $table->dropColumn('type');
            }
            // Kembalikan package jadi enum not null (opsional, hati-hati jika ada data null)
            // $table->enum('package', ['basic', 'entrepreneur', 'professional'])->nullable(false)->change();
        });
    }
};