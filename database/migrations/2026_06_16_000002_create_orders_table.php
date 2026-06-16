<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('game_id')->constrained()->restrictOnDelete();
            $table->foreignId('game_product_id')->constrained()->restrictOnDelete();
            $table->string('player_id');
            $table->string('server')->nullable();
            $table->string('customer_phone');
            $table->string('payment_method');
            $table->decimal('amount_lkr', 12, 2);
            $table->string('status')->default('pending_payment');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
