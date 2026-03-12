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
            
            // Add status field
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
            $table->index('user_type', 'idx_users_user_type');
            $table->index('status', 'idx_users_status');
            $table->index('parent_id', 'idx_users_parent_id');
            $table->index('kyc_status', 'idx_users_kyc_status');
        });

        // Update existing users
        DB::table('users')->whereNull('user_type')->update(['user_type' => 'customer']);
        DB::table('users')->whereNull('status')->update(['status' => 'pending']);
        DB::table('users')->whereNull('kyc_status')->update(['kyc_status' => 'pending']);
    }

    public function down(): void
    {
        // For SQL Server, we need to drop constraints and indexes before dropping columns
        if (DB::connection()->getDriverName() === 'sqlsrv') {
            $this->dropSqlServerColumns();
        } else {
            // For other databases
            Schema::table('users', function (Blueprint $table) {
                $columns = [
                    'user_type', 'status', 'parent_id', 'phone', 'address', 
                    'kyc_status', 'kyc_documents'
                ];
                
                // Drop indexes first
                $table->dropIndex(['user_type']);
                $table->dropIndex(['status']);
                $table->dropIndex(['parent_id']);
                $table->dropIndex(['kyc_status']);
                
                // Then drop columns
                foreach ($columns as $column) {
                    if (Schema::hasColumn('users', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
    
    /**
     * Special handling for SQL Server
     */
    private function dropSqlServerColumns(): void
    {
        $columns = ['user_type', 'status', 'parent_id', 'phone', 'address', 'kyc_status', 'kyc_documents'];
        $driverName = DB::connection()->getDriverName();
        
        // Drop indexes first
        $indexes = [
            'idx_users_user_type',
            'idx_users_status', 
            'idx_users_parent_id',
            'idx_users_kyc_status',
            'users_user_type_index',
            'users_status_index',
            'users_parent_id_index',
            'users_kyc_status_index'
        ];
        
        foreach ($indexes as $index) {
            try {
                DB::statement("DROP INDEX IF EXISTS {$index} ON users");
            } catch (\Exception $e) {
                // Index might not exist
            }
        }
        
        // Drop default constraints and columns for SQL Server
        foreach ($columns as $column) {
            if (Schema::hasColumn('users', $column)) {
                try {
                    // Drop default constraints for this column
                    DB::statement("
                        DECLARE @sql NVARCHAR(MAX) = '';
                        SELECT @sql += 'ALTER TABLE users DROP CONSTRAINT ' + OBJECT_NAME(default_object_id) + ';'
                        FROM sys.columns 
                        WHERE object_id = OBJECT_ID('users') 
                        AND name = '{$column}'
                        AND default_object_id <> 0;
                        EXEC(@sql);
                    ");
                    
                    // Drop the column
                    Schema::table('users', function (Blueprint $table) use ($column) {
                        $table->dropColumn($column);
                    });
                } catch (\Exception $e) {
                    // Try simple drop column
                    try {
                        Schema::table('users', function (Blueprint $table) use ($column) {
                            $table->dropColumn($column);
                        });
                    } catch (\Exception $e2) {
                        // Column might not exist or already dropped
                    }
                }
            }
        }
    }
};