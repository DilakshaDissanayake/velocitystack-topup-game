<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('player_name')->nullable()->after('player_id');
            $table->string('verification_token')->nullable()->after('player_name');
            $table->string('payment_ref')->nullable()->after('payment_method');
            $table->timestamp('paid_at')->nullable()->after('status');
            $table->timestamp('fulfilled_at')->nullable()->after('paid_at');
            $table->text('failure_reason')->nullable()->after('fulfilled_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'player_name',
                'verification_token',
                'payment_ref',
                'paid_at',
                'fulfilled_at',
                'failure_reason',
            ]);
        });
    }
};
