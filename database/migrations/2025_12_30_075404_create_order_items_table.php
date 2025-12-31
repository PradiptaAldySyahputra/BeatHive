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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel orders (Induk Transaksi)
            $table->foreignId('order_id')
                  ->constrained('orders')
                  ->onDelete('cascade');

            // Relasi ke Track (Bisa Null jika yang dibeli SFX)
            $table->foreignId('track_id')
                  ->nullable()
                  ->constrained('tracks')
                  ->onDelete('cascade');

            // Relasi ke Sound Effect (Bisa Null jika yang dibeli Track)
            $table->foreignId('sound_effect_id')
                  ->nullable()
                  ->constrained('sound_effects')
                  ->onDelete('cascade');

            // Relasi ke Jenis Lisensi (Personal/Commercial)
            // Sesuai koreksi Anda, kita gunakan 'sound_license_id'
            $table->foreignId('sound_license_id')
                  ->constrained('sound_licenses')
                  ->onDelete('cascade');

            // Harga saat transaksi terjadi (untuk history)
            $table->decimal('price', 15, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};