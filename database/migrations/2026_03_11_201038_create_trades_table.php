<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('trade_number')->unique();
            $table->string('exchange_trade_id')->nullable();
            $table->decimal('quantity', 15, 2);
            $table->decimal('price', 15, 2);
            $table->decimal('value', 15, 2);
            $table->decimal('brokerage', 15, 2)->default(0);
            $table->decimal('taxes', 15, 2)->default(0);
            $table->decimal('net_amount', 15, 2);
            $table->timestamp('trade_time');
            $table->json('exchange_response')->nullable();
            $table->string('settlement_status')->default('PENDING'); // PENDING, SETTLED
            $table->timestamp('settled_at')->nullable();
            $table->timestamps();
            
            $table->index('exchange_trade_id');
            $table->index('trade_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trades');
    }
};