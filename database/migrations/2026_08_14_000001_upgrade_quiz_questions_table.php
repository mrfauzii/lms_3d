<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quiz_questions', function (Blueprint $table) {
            $table->string('type')->default('single_choice')->after('quiz_id');
            $table->json('options')->nullable()->after('question');
            $table->json('correct_answers')->nullable()->after('options');
            $table->text('explanation')->nullable()->after('correct_answers');

            $table->string('option_a')->nullable()->change();
            $table->string('option_b')->nullable()->change();
            $table->string('option_c')->nullable()->change();
            $table->string('option_d')->nullable()->change();
            $table->string('correct_answer', 50)->nullable()->change();
        });

        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->json('user_answers')->nullable()->after('score');
            $table->json('feedback')->nullable()->after('user_answers');
            $table->boolean('needs_manual_grading')->default(false)->after('feedback');
            $table->float('score')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('quiz_questions', function (Blueprint $table) {
            $table->dropColumn(['type', 'options', 'correct_answers', 'explanation']);
        });

        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->dropColumn(['user_answers', 'feedback', 'needs_manual_grading']);
        });
    }
};
