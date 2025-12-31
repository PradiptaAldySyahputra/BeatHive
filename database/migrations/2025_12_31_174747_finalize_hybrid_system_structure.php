<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Paket Langganan (Agar Admin bisa CRUD harga)
        if (!Schema::hasTable('subscription_plans')) {
            Schema::create('subscription_plans', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->decimal('price', 15, 2);
                $table->integer('duration_days')->default(30);
                $table->text('description')->nullable();
                $table->json('features')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            // Seed Data Default
            DB::table('subscription_plans')->insert([
                ['name' => 'Basic', 'slug' => 'basic', 'price' => 0, 'features' => '["Personal License", "Low Quality Preview"]', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Entrepreneur', 'slug' => 'entrepreneur', 'price' => 159000, 'features' => '["Commercial License", "Unlimited Download"]', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Professional', 'slug' => 'professional', 'price' => 299000, 'features' => '["Client Work", "Priority Support"]', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // 2. Tabel Order Items (Detail Keranjang)
        if (!Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
                $table->foreignId('track_id')->nullable()->constrained('tracks')->onDelete('cascade');
                $table->foreignId('sound_effect_id')->nullable()->constrained('sound_effects')->onDelete('cascade');
                $table->foreignId('sound_license_id')->constrained('sound_licenses')->onDelete('cascade');
                $table->decimal('price', 15, 2);
                $table->timestamps();
            });
        }

        // 3. Update Tabel Orders (Agar Package Boleh NULL saat beli satuan)
        Schema::table('orders', function (Blueprint $table) {
            DB::statement("ALTER TABLE orders MODIFY COLUMN package VARCHAR(255) NULL");
            if (!Schema::hasColumn('orders', 'type')) {
                $table->enum('type', ['subscription', 'purchase'])->default('subscription')->after('order_id');
            }
        });

        // 4. Update Tracks & SoundEffects (Status Moderasi)
        if (!Schema::hasColumn('tracks', 'status')) {
            Schema::table('tracks', function (Blueprint $table) {
                $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->after('is_published');
                $table->text('rejection_reason')->nullable()->after('status');
            });
        }
        if (!Schema::hasColumn('sound_effects', 'status')) {
            Schema::table('sound_effects', function (Blueprint $table) {
                $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->after('is_active');
                $table->text('rejection_reason')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('subscription_plans');
    }
};