<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoice_redemptions', function (Blueprint $table) {
            // NULL = not yet processed by royalty cron; stamped when done.
            // The cron queries WHERE royalty_processed_at IS NULL — this is faster
            // than scanning royalty_transactions for every redemption row.
            $table->timestamp('royalty_processed_at')->nullable()->after('redeemed_at');
        });
    }

    public function down(): void
    {
        Schema::table('invoice_redemptions', function (Blueprint $table) {
            $table->dropColumn('royalty_processed_at');
        });
    }
};
