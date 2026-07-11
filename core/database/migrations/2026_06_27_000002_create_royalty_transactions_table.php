<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('royalty_transactions', function (Blueprint $table) {
            $table->id();

            // Who receives the royalty
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Who made the purchase (the downline)
            $table->unsignedBigInteger('downline_user_id');
            $table->foreign('downline_user_id')->references('id')->on('users')->onDelete('cascade');

            // What triggered it
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('invoice_redemption_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');

            // Snapshots at the time of calculation (never rely on live product data)
            $table->decimal('cost_price', 10, 2)->comment('Snapshot of product cost_price at calc time');
            $table->decimal('percentage', 5, 2)->comment('Snapshot of royalty_members.percentage at calc time');
            $table->decimal('amount', 10, 2)->comment('cost_price * percentage / 100');

            // 0 = pending credit, 1 = credited to wallet
            $table->tinyInteger('status')->default(0);
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            // Primary guard against double-crediting the same product from the same redemption
            $table->unique(['user_id', 'invoice_redemption_id', 'product_id'], 'unique_royalty_credit');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('royalty_transactions');
    }
};
