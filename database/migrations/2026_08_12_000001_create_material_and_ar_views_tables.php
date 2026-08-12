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
        Schema::create('material_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('material_id')->constrained('materials')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['user_id', 'material_id']);
        });

        Schema::create('ar_asset_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('ar_asset_id')->constrained('ar_assets')->onDelete('cascade');
            $table->string('interaction_type')->default('view'); // 'preview_3d', 'ar_scan', 'download'
            $table->timestamps();

            $table->unique(['user_id', 'ar_asset_id', 'interaction_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ar_asset_views');
        Schema::dropIfExists('material_views');
    }
};
