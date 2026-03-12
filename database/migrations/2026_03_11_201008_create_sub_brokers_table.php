<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sub_brokers', function (Blueprint $table) {
            $table->id();
            
            // Keep user_id with cascade (safe)
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');
            
            // broker_id - no action to prevent cycles
            $table->unsignedBigInteger('broker_id');
            $table->foreign('broker_id')
                  ->references('id')
                  ->on('brokers')
                  ->onDelete('no action');
            
            // Sub-broker identification
            $table->string('sub_broker_code')->unique();
            $table->string('name');
            
            // Financial details
            $table->decimal('commission_rate', 5, 2)->default(0.25);
            $table->decimal('deposit_required', 15, 2)->default(50000);
            $table->decimal('current_deposit', 15, 2)->default(0);
            $table->decimal('total_turnover', 15, 2)->default(0);
            $table->integer('max_customers')->default(50);
            
            // Contact information
            $table->string('contact_person');
            $table->string('contact_email');
            $table->string('contact_phone');
            $table->text('office_address');
            
            // Bank details as JSON
            $table->json('bank_details')->nullable();
            
            // Status and approval tracking
            $table->string('status')->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('approved_at')->nullable();
            
            // Who approved this sub-broker - NO FOREIGN KEY CONSTRAINT
            // Just store the user ID without constraint to avoid cycles
            $table->unsignedBigInteger('approved_by')->nullable();
            
            // Add indexes for better performance
            $table->index('sub_broker_code');
            $table->index('status');
            $table->index('broker_id');
            $table->index('approved_by');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_brokers');
    }
};