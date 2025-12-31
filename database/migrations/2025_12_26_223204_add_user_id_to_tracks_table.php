<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('tracks', function (Blueprint $table) {
        // Tambahkan kolom user_id yang nullable (karena data lama belum punya user)
        // Dan relasikan ke tabel users
        $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('tracks', function (Blueprint $table) {
        $table->dropForeign(['user_id']);
        $table->dropColumn('user_id');
    });
}
};
