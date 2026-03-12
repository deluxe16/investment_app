<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brokers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('broker_code')->unique();
            $table->string('company_name');
            $table->string('registration_number')->unique();
            $table->string('license_number')->unique();
            $table->date('license_expiry');
            $table->decimal('commission_rate', 5, 2)->default(0.50);
            $table->decimal('deposit_required', 15, 2)->default(100000);
            $table->decimal('current_deposit', 15, 2)->default(0);
            $table->decimal('total_turnover', 15, 2)->default(0);
            $table->integer('max_sub_brokers')->default(10);
            $table->json('exchange_memberships')->nullable();
            $table->string('contact_person');
            $table->string('contact_email');
            $table->string('contact_phone');
            $table->text('office_address');
            $table->string('website')->nullable();
            $table->json('bank_details')->nullable();
            $table->string('status')->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brokers');
    }
};