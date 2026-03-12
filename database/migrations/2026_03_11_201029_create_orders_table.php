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
            
            // Customer relationship - keep cascade (this is safe)
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');
            
            // Broker relationship - NO ACTION to prevent cycles
            $table->unsignedBigInteger('broker_id')->nullable();
            
            // Sub-broker relationship - NO ACTION to prevent cycles
            $table->unsignedBigInteger('sub_broker_id')->nullable();
            
            // Equity relationship - NO ACTION
            $table->unsignedBigInteger('equity_id');
            
            // Cancelled by relationship - NO ACTION
            $table->unsignedBigInteger('cancelled_by')->nullable();
            
            // Order details
            $table->string('order_type'); // BUY, SELL
            $table->string('transaction_type'); // REGULAR, MARGIN, INTRADAY
            $table->decimal('quantity', 15, 2);
            $table->decimal('price', 15, 2)->nullable(); // For limit orders
            $table->decimal('trigger_price', 15, 2)->nullable(); // For stop-loss
            $table->string('price_type'); // MARKET, LIMIT, STOP_LOSS, STOP_LOSS_LIMIT
            $table->string('validity'); // DAY, IOC, GTC, GTD
            $table->date('valid_until')->nullable(); // For GTD
            
            // Order status
            $table->string('status')->default('PENDING'); // PENDING, SENT_TO_EXCHANGE, PARTIALLY_FILLED, FILLED, CANCELLED, REJECTED
            $table->decimal('filled_quantity', 15, 2)->default(0);
            $table->decimal('pending_quantity', 15, 2)->default(0);
            $table->decimal('average_fill_price', 15, 2)->nullable();
            $table->decimal('total_value', 15, 2)->nullable();
            
            // Financial details
            $table->decimal('brokerage', 15, 2)->default(0);
            $table->decimal('taxes', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->nullable();
            
            // Exchange communication
            $table->string('exchange_order_id')->nullable();
            $table->json('exchange_response')->nullable();
            $table->text('rejection_reason')->nullable();
            
            // Timestamps
            $table->timestamp('sent_to_exchange_at')->nullable();
            $table->timestamp('filled_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancellation_reason')->nullable();
            
            // Tracking information
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
            
            // Add foreign key constraints separately with NO ACTION
            $table->foreign('broker_id')
                  ->references('id')
                  ->on('brokers')
                  ->onDelete('no action'); // Changed from set null to no action
            
            $table->foreign('sub_broker_id')
                  ->references('id')
                  ->on('sub_brokers')
                  ->onDelete('no action'); // Changed from set null to no action
            
            $table->foreign('equity_id')
                  ->references('id')
                  ->on('equities')
                  ->onDelete('no action'); // Changed from cascade to no action
            
            $table->foreign('cancelled_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('no action'); // Changed from set null to no action
            
            // Indexes for better performance
            $table->index(['user_id', 'status', 'created_at']);
            $table->index(['broker_id', 'status']);
            $table->index(['sub_broker_id', 'status']);
            $table->index('exchange_order_id');
            $table->index('order_number');
            $table->index('status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};