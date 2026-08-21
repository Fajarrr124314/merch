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
        // 1. Create regions table
        Schema::create('regions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->timestamps();
        });

        // 2. Add region_id to users table
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('region_id')->nullable()->after('store_name')->constrained('regions')->nullOnDelete();
        });

        // 3. Add audit finding columns to store_standard_checklists table
        Schema::table('store_standard_checklists', function (Blueprint $table) {
            $table->foreignId('auditor_id')->nullable()->after('item_id')->constrained('users')->nullOnDelete();
            $table->text('finding_notes')->nullable()->after('notes');
            $table->string('finding_photo_path')->nullable()->after('finding_notes');
            $table->string('fix_photo_path')->nullable()->after('finding_photo_path');
            $table->text('fix_notes')->nullable()->after('fix_photo_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('store_standard_checklists', function (Blueprint $table) {
            $table->dropForeign(['auditor_id']);
            $table->dropColumn(['auditor_id', 'finding_notes', 'finding_photo_path', 'fix_photo_path', 'fix_notes']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['region_id']);
            $table->dropColumn('region_id');
        });

        Schema::dropIfExists('regions');
    }
};
