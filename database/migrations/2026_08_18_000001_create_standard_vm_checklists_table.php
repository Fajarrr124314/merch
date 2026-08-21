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
        // Table for standard VM subfeature categories (Supermarket, Public Area, Fashion, Food Court, Identitas Tampak Toko)
        Schema::create('standard_vm_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Table for standard VM checklist items (titik pemeriksaan) under each category
        Schema::create('standard_vm_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('standard_vm_categories')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Table for store submissions / completion of standard VM items
        Schema::create('store_standard_checklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('store_name');
            $table->foreignId('item_id')->constrained('standard_vm_items')->onDelete('cascade');
            $table->enum('status', ['sesuai', 'perlu_perbaikan', 'tidak_ada', 'belum'])->default('belum');
            $table->boolean('is_completed')->default(false);
            $table->string('photo_path')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('checked_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'item_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_standard_checklists');
        Schema::dropIfExists('standard_vm_items');
        Schema::dropIfExists('standard_vm_categories');
    }
};
