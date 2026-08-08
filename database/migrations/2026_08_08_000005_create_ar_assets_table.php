<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ar_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('category')->default('Mesin'); // e.g. Transmisi, Komponen, Mesin
            $table->string('marker_image_path'); // .png, .jpg, .jpeg
            $table->string('pattern_file_path'); // .patt
            $table->string('model_file_path');   // .glb, .gltf
            $table->enum('visibility', ['private', 'shared'])->default('shared');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ar_assets');
    }
};
