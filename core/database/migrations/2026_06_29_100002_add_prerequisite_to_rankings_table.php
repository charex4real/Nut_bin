<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rankings', function (Blueprint $table) {
            $table->foreignId('requires_downline_ranking_id')
                  ->nullable()
                  ->after('sort_order')
                  ->constrained('rankings')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('rankings', function (Blueprint $table) {
            $table->dropForeign(['requires_downline_ranking_id']);
            $table->dropColumn('requires_downline_ranking_id');
        });
    }
};
