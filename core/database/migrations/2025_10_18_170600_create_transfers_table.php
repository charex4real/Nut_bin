<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_transfers_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransfersTable extends Migration
{
    public function up()
    {
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('source_field'); // Which field the transfer came from
            $table->string('source_label'); // Human-readable label
            $table->decimal('amount', 10, 2);
            $table->tinyInteger('status')->default(1); // 1=pending, 2=completed, 3=failed
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('transfers');
    }
}