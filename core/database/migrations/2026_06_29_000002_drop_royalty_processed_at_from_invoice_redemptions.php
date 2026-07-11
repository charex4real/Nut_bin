<?php

// Fix #4 — royalty_processed_at is dead code. The per-member processing model
// (each RoyaltyMember processes independently) makes a per-redemption "fully
// processed" flag meaningless. The unique constraint on royalty_transactions is
// the sole double-credit guard.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoice_redemptions', function (Blueprint $table) {
            $table->dropColumn('royalty_processed_at');
        });
    }

    public function down(): void
    {
        Schema::table('invoice_redemptions', function (Blueprint $table) {
            $table->timestamp('royalty_processed_at')->nullable()->after('redeemed_at');
        });
    }
};
