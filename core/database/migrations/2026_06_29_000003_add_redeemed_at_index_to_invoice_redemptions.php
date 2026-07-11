<?php

// Fix #6 — whereDate('redeemed_at', today()) runs on every cron iteration per
// royalty member. Without an index this is a full table scan; the index makes
// it a range seek.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoice_redemptions', function (Blueprint $table) {
            $table->index('redeemed_at', 'idx_invoice_redemptions_redeemed_at');
        });
    }

    public function down(): void
    {
        Schema::table('invoice_redemptions', function (Blueprint $table) {
            $table->dropIndex('idx_invoice_redemptions_redeemed_at');
        });
    }
};
