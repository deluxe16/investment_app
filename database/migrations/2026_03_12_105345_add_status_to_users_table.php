<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Add user type field
            if (!Schema::hasColumn('users', 'user_type')) {
                $table->string('user_type')->default('customer');
            }
            
            // Add status field - use 'pending' as default
            if (!Schema::hasColumn('users', 'status')) {
                $table->string('status')->default('pending');
            }
            
            // Add parent_id for hierarchical relationships
            if (!Schema::hasColumn('users', 'parent_id')) {
                $table->unsignedBigInteger('parent_id')->nullable();
            }
            
            // Add contact fields
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable();
            }
            
            if (!Schema::hasColumn('users', 'address')) {
                $table->text('address')->nullable();
            }
            
            // Add KYC fields
            if (!Schema::hasColumn('users', 'kyc_status')) {
                $table->string('kyc_status')->default('pending');
            }
            
            if (!Schema::hasColumn('users', 'kyc_documents')) {
                $table->json('kyc_documents')->nullable();
            }
            
            // Add indexes
            $table->index('user_type');
            $table->index('status');
            $table->index('parent_id');
            $table->index('kyc_status');
        });

        // Update existing users
        DB::table('users')->whereNull('user_type')->update(['user_type' => 'customer']);
        DB::table('users')->whereNull('status')->update(['status' => 'pending']);
        DB::table('users')->whereNull('kyc_status')->update(['kyc_status' => 'pending']);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [
                'user_type', 
                'status', 
                'parent_id', 
                'phone', 
                'address', 
                'kyc_status', 
                'kyc_documents'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};