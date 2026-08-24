<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add course_meeting_id to question_banks if not present
        Schema::table('question_banks', function (Blueprint $table) {
            if (!Schema::hasColumn('question_banks', 'course_meeting_id')) {
                $table->foreignId('course_meeting_id')->nullable()->after('course_id')
                    ->constrained('course_meetings')->onDelete('set null');
            }
        });

        // 2. Add course_id and parent_quiz_id to quizzes, make course_meeting_id nullable
        Schema::table('quizzes', function (Blueprint $table) {
            if (!Schema::hasColumn('quizzes', 'course_id')) {
                $table->foreignId('course_id')->nullable()->after('id')
                    ->constrained('courses')->onDelete('cascade');
            }
            if (!Schema::hasColumn('quizzes', 'parent_quiz_id')) {
                $table->foreignId('parent_quiz_id')->nullable()->after('type')
                    ->constrained('quizzes')->onDelete('set null');
            }
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->unsignedBigInteger('course_meeting_id')->nullable()->change();
        });

        // 3. Add group column to course_user (kontrol / eksperimen)
        Schema::table('course_user', function (Blueprint $table) {
            if (!Schema::hasColumn('course_user', 'group')) {
                $table->string('group')->default('eksperimen')->after('user_id'); // 'kontrol', 'eksperimen'
            }
        });
    }

    public function down(): void
    {
        Schema::table('question_banks', function (Blueprint $table) {
            $table->dropForeign(['course_meeting_id']);
            $table->dropColumn('course_meeting_id');
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropForeign(['course_id']);
            $table->dropForeign(['parent_quiz_id']);
            $table->dropColumn(['course_id', 'parent_quiz_id']);
        });

        Schema::table('course_user', function (Blueprint $table) {
            $table->dropColumn('group');
        });
    }
};
