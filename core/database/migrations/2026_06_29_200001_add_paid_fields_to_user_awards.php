<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_awards', function (Blueprint $table) {
            $table->timestamp('paid_at')->nullable()->after('achieved_date');
            // The admin user_id who marked it paid. Nullable FK, set null if admin deleted.
            $table->foreignId('paid_by')->nullable()->after('paid_at')
                  ->constrained('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('user_awards', function (Blueprint $table) {
            $table->dropForeign(['paid_by']);
            $table->dropColumn(['paid_at', 'paid_by']);
        });
    }
};
