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
        Schema::table('orders', function (Blueprint $table) {
            // 1. Ubah kolom 'package' agar BOLEH KOSONG (nullable)
            // Karena kalau beli satuan (per-item), tidak ada nama paketnya.
            // Pastikan Anda sudah install 'doctrine/dbal' jika error mengubah kolom enum
            $table->enum('package', ['basic', 'entrepreneur', 'professional'])->nullable()->change();

            // 2. Tambahkan kolom 'type' untuk membedakan transaksi
            // subscription = Langganan bulanan
            // purchase = Beli putus (satuan)
            $table->enum('type', ['subscription', 'purchase'])
                  ->default('subscription')
                  ->after('order_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Kembalikan ke kondisi semula (Not Null)
            // Hati-hati, ini bisa error jika ada data yang null
            // $table->enum('package', ['basic', 'entrepreneur', 'professional'])->nullable(false)->change();
            
            $table->dropColumn('type');
        });
    }
};