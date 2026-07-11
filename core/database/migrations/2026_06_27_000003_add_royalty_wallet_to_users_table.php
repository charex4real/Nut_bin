<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Stored alongside the other bonus columns (stockist_rebate, unilevel_bonus, etc.)
            $table->decimal('royalty_wallet', 10, 2)->default(0)->after('upgrade_bonus');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('royalty_wallet');
        });
    }
};
