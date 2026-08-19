<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_banks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->string('category')->default('Umum');
            $table->string('difficulty')->default('sedang'); // mudah, sedang, sulit
            $table->string('type')->default('single_choice'); // single_choice, multiple_choice, true_false, short_answer, essay
            $table->text('question');
            $table->json('options')->nullable();
            $table->json('correct_answers')->nullable();
            $table->text('explanation')->nullable();
            $table->integer('weight')->default(1);
            $table->timestamps();
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->string('feedback_visibility')->default('after_submit')->after('shuffle_options'); // after_submit, after_close, hidden
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_banks');
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn('feedback_visibility');
        });
    }
};
