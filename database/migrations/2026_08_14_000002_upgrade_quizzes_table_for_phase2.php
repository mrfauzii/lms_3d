<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->string('layout')->default('all_in_one')->after('max_attempts'); // all_in_one, one_per_page
            $table->string('grading_method')->default('highest')->after('layout'); // highest, average, latest
            $table->string('passcode')->nullable()->after('grading_method');
            $table->timestamp('available_at')->nullable()->after('passcode');
            $table->timestamp('expired_at')->nullable()->after('available_at');
            $table->boolean('shuffle_questions')->default(false)->after('expired_at');
            $table->boolean('shuffle_options')->default(false)->after('shuffle_questions');
        });

        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->integer('tab_switch_count')->default(0)->after('needs_manual_grading');
        });
    }

    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn([
                'layout',
                'grading_method',
                'passcode',
                'available_at',
                'expired_at',
                'shuffle_questions',
                'shuffle_options',
            ]);
        });

        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->dropColumn('tab_switch_count');
        });
    }
};
