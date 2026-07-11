<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('awards', function (Blueprint $table) {
            // Null = no downline prerequisite (awards 1 & 2).
            // Non-null = both the left and right leg must contain at least one
            // user who has already achieved this referenced award.
            $table->foreignId('requires_downline_award_id')
                  ->nullable()
                  ->after('sort_order')
                  ->constrained('awards')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('awards', function (Blueprint $table) {
            $table->dropForeign(['requires_downline_award_id']);
            $table->dropColumn('requires_downline_award_id');
        });
    }
};
