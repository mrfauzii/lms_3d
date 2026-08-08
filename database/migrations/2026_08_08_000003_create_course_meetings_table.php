<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_meetings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->unsignedTinyInteger('meeting_number'); // 1..16
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['course_id', 'meeting_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_meetings');
    }
};
