<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('question_banks', function (Blueprint $table) {
            // Collection grouping
            $table->foreignId('collection_id')->nullable()->after('course_id')
                ->constrained('question_bank_collections')->onDelete('set null');

            // Ownership & review tracking
            $table->foreignId('created_by')->nullable()->after('weight')
                ->constrained('users')->onDelete('set null');
            $table->foreignId('reviewed_by')->nullable()->after('created_by')
                ->constrained('users')->onDelete('set null');

            // Review workflow (opsional)
            $table->string('status')->default('approved')->after('reviewed_by'); // draft, needs_review, approved, archived
            $table->text('review_notes')->nullable()->after('status');

            // Usage & analytics tracking
            $table->unsignedInteger('usage_count')->default(0)->after('review_notes');
            $table->float('difficulty_index')->nullable()->after('usage_count'); // P-value: 0.0 - 1.0
            $table->float('discrimination_index')->nullable()->after('difficulty_index'); // -1.0 to 1.0
            $table->json('tags')->nullable()->after('discrimination_index');

            // Versioning
            $table->unsignedInteger('version')->default(1)->after('tags');
            $table->timestamp('last_used_at')->nullable()->after('version');
        });
    }

    public function down(): void
    {
        Schema::table('question_banks', function (Blueprint $table) {
            $table->dropForeign(['collection_id']);
            $table->dropForeign(['created_by']);
            $table->dropForeign(['reviewed_by']);
            $table->dropColumn([
                'collection_id',
                'created_by',
                'reviewed_by',
                'status',
                'review_notes',
                'usage_count',
                'difficulty_index',
                'discrimination_index',
                'tags',
                'version',
                'last_used_at',
            ]);
        });
    }
};
