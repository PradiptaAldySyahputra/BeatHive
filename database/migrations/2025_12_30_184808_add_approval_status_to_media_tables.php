<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Update Tracks
        Schema::table('tracks', function (Blueprint $table) {
            // pending: baru upload, approved: tayang, rejected: ditolak/revisi
            $table->enum('status', ['pending', 'approved', 'rejected'])
                  ->default('pending')
                  ->after('is_published');
            
            $table->text('rejection_reason')->nullable()->after('status');
        });

        // Update Sound Effects
        Schema::table('sound_effects', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved', 'rejected'])
                  ->default('pending')
                  ->after('is_active');
            
            $table->text('rejection_reason')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('tracks', function (Blueprint $table) {
            $table->dropColumn(['status', 'rejection_reason']);
        });
        Schema::table('sound_effects', function (Blueprint $table) {
            $table->dropColumn(['status', 'rejection_reason']);
        });
    }
};