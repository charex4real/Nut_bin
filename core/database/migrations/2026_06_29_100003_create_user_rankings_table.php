<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_rankings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('ranking_id')->constrained()->onDelete('cascade');
            $table->timestamp('achieved_date')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'ranking_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_rankings');
    }
};
