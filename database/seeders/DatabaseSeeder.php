<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name' => 'John Smith',
                'email' => 'john.smith@email.com',
                'phone' => '555-0101',
                'address' => '123 Main St, New York, NY 10001',
            ],
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah.j@email.com',
                'phone' => '555-0102',
                'address' => '456 Oak Ave, Los Angeles, CA 90001',
            ],
            [
                'name' => 'Michael Brown',
                'email' => 'michael.brown@email.com',
                'phone' => '555-0103',
                'address' => '789 Pine Rd, Chicago, IL 60601',
            ],
            [
                'name' => 'Emily Davis',
                'email' => 'emily.davis@email.com',
                'phone' => '555-0104',
                'address' => '321 Elm St, Houston, TX 77001',
            ],
            [
                'name' => 'Robert Wilson',
                'email' => 'robert.w@email.com',
                'phone' => '555-0105',
                'address' => '654 Maple Dr, Phoenix, AZ 85001',
            ],
            [
                'name' => 'Jennifer Lee',
                'email' => 'jennifer.lee@email.com',
                'phone' => '555-0106',
                'address' => '987 Cedar Ln, Philadelphia, PA 19101',
            ],
            [
                'name' => 'David Martinez',
                'email' => 'david.m@email.com',
                'phone' => '555-0107',
                'address' => '147 Birch Ave, San Antonio, TX 78201',
            ],
            [
                'name' => 'Lisa Anderson',
                'email' => 'lisa.a@email.com',
                'phone' => '555-0108',
                'address' => '258 Spruce St, San Diego, CA 92101',
            ],
            [
                'name' => 'James Taylor',
                'email' => 'james.t@email.com',
                'phone' => '555-0109',
                'address' => '369 Willow Rd, Dallas, TX 75201',
            ],
            [
                'name' => 'Maria Garcia',
                'email' => 'maria.g@email.com',
                'phone' => '555-0110',
                'address' => '741 Ash Blvd, San Jose, CA 95101',
            ]
        ];

        $this->command->info('Starting customer seeding...');
        
        $inserted = 0;
        $updated = 0;
        
        foreach ($customers as $customer) {
            $existingCustomer = DB::table('customers')
                ->where('email', $customer['email'])
                ->first();
            
            if ($existingCustomer) {
                // Update existing
                DB::table('customers')
                    ->where('email', $customer['email'])
                    ->update([
                        'name' => $customer['name'],
                        'phone' => $customer['phone'],
                        'address' => $customer['address'],
                        'updated_at' => Carbon::now(),
                    ]);
                $updated++;
                $this->command->info("✓ Updated: {$customer['name']}");
            } else {
                // Insert new
                DB::table('customers')->insert([
                    'name' => $customer['name'],
                    'email' => $customer['email'],
                    'phone' => $customer['phone'],
                    'address' => $customer['address'],
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
                $inserted++;
                $this->command->info("✓ Inserted: {$customer['name']}");
            }
        }
        
        $this->command->info('─────────────────────────────────');
        $this->command->info(" Customer Seeding Complete!");
        $this->command->info("   Inserted: {$inserted}");
        $this->command->info("   Updated: {$updated}");
        $this->command->info("   Total: " . ($inserted + $updated));
        $this->command->info('─────────────────────────────────');
    }
}