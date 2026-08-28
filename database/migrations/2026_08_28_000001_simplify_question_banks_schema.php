<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('question_banks', function (Blueprint $table) {
            if (Schema::hasColumn('question_banks', 'collection_id')) {
                $table->dropForeign(['collection_id']);
                $table->dropColumn('collection_id');
            }
            if (Schema::hasColumn('question_banks', 'category')) {
                $table->dropColumn('category');
            }
            if (Schema::hasColumn('question_banks', 'difficulty')) {
                $table->dropColumn('difficulty');
            }
            if (Schema::hasColumn('question_banks', 'weight')) {
                $table->dropColumn('weight');
            }
        });

        Schema::dropIfExists('question_bank_collections');
    }

    public function down(): void
    {
        Schema::create('question_bank_collections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('owner_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('visibility')->default('shared');
            $table->timestamps();
        });

        Schema::table('question_banks', function (Blueprint $table) {
            $table->foreignId('collection_id')->nullable()->after('course_id')
                ->constrained('question_bank_collections')->onDelete('set null');
            $table->string('category')->default('Umum')->after('course_id');
            $table->string('difficulty')->default('sedang')->after('category');
            $table->integer('weight')->default(1)->after('explanation');
        });
    }
};
