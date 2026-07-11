<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('royalty_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('percentage', 5, 2)->comment('Percentage of cost_price awarded as royalty');
            $table->boolean('is_active')->default(true);
            $table->foreignId('added_by')->constrained('admins')->onDelete('cascade');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique('user_id'); // one royalty config per user
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('royalty_members');
    }
};
