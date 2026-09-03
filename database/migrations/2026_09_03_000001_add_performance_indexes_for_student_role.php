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
        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->index(['user_id', 'quiz_id', 'status'], 'idx_quiz_attempts_user_quiz_status');
        });

        Schema::table('assignment_submissions', function (Blueprint $table) {
            $table->index(['user_id', 'assignment_id'], 'idx_assignment_subs_user_assignment');
        });

        Schema::table('course_meetings', function (Blueprint $table) {
            $table->index(['course_id', 'meeting_number'], 'idx_course_meetings_course_number');
        });

        Schema::table('materials', function (Blueprint $table) {
            $table->index('course_meeting_id', 'idx_materials_meeting');
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->index(['course_meeting_id', 'status'], 'idx_quizzes_meeting_status');
        });

        Schema::table('assignments', function (Blueprint $table) {
            $table->index(['course_meeting_id', 'status'], 'idx_assignments_meeting_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropIndex('idx_assignments_meeting_status');
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropIndex('idx_quizzes_meeting_status');
        });

        Schema::table('materials', function (Blueprint $table) {
            $table->dropIndex('idx_materials_meeting');
        });

        Schema::table('course_meetings', function (Blueprint $table) {
            $table->dropIndex('idx_course_meetings_course_number');
        });

        Schema::table('assignment_submissions', function (Blueprint $table) {
            $table->dropIndex('idx_assignment_subs_user_assignment');
        });

        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->dropIndex('idx_quiz_attempts_user_quiz_status');
        });
    }
};
