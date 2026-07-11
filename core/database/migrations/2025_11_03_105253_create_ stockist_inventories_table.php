<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    public function up(): void
    {
        Schema::create('stockist_inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stockist_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained('stockist_products')->onDelete('cascade');
            $table->integer('quantity')->default(0);
            $table->integer('min_stock_level')->default(10);
            $table->integer('max_stock_level')->default(100);
            $table->decimal('unit_cost', 10, 2)->default(0);
            $table->decimal('total_value', 10, 2)->default(0);
            $table->timestamp('last_restocked_at')->nullable();
            $table->timestamps();
            $table->unique(['stockist_id', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stockist_inventories');
    }
};
