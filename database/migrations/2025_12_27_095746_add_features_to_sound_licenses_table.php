<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('sound_licenses', function (Blueprint $table) {
            // Menambah kolom fitur (JSON) untuk menampung list bullet points
            $table->json('features')->nullable()->after('price'); 
            // Menambah kolom tipe untuk logika sistem
            $table->string('type')->default('personal')->after('name'); 
            // Menambah urutan tampilan
            $table->integer('sort_order')->default(0)->after('features');
        });
    }

    public function down()
    {
        Schema::table('sound_licenses', function (Blueprint $table) {
            $table->dropColumn(['features', 'type', 'sort_order']);
        });
    }
};