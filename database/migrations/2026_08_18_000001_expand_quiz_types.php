<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE quizzes MODIFY COLUMN type VARCHAR(50) NOT NULL DEFAULT 'quiz'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE quizzes MODIFY COLUMN type VARCHAR(50) NOT NULL DEFAULT 'pre_test'");
    }
};
