<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('equity_id')->constrained()->onDelete('cascade');
            $table->decimal('face_value', 15, 2)->default(0);
            $table->decimal('average_price', 15, 2)->default(0);
            $table->decimal('market_price', 15, 2)->default(0);
            $table->decimal('holding_value', 15, 2)->default(0);
            $table->decimal('market_value', 15, 2)->default(0);
            $table->decimal('gain_loss', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investments');
    }
};