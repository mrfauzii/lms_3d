<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->string('code')->unique();
            $table->string('name');
            $table->integer('semester_level');
            $table->integer('sks');
            $table->string('academic_year'); // e.g. "2026/2027"
            $table->enum('academic_term', ['ganjil', 'genap'])->default('ganjil');
            $table->text('description')->nullable();
            $table->enum('status', ['draft', 'published'])->default('published');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
