<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exchange_members', function (Blueprint $table) {
            $table->id();
            $table->string('member_code')->unique();
            $table->string('name');
            $table->string('exchange_name'); // NSE, BSE, etc.
            $table->string('member_type'); // TRADING_MEMBER, CLEARING_MEMBER, etc.
            $table->string('status')->default('active');
            $table->json('supported_segments')->nullable(); // EQ, FO, CD, etc.
            $table->json('api_config')->nullable();
            $table->string('contact_person');
            $table->string('contact_email');
            $table->string('contact_phone');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exchange_members');
    }
};