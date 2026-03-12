<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EquitySeeder extends Seeder
{
    public function run(): void
    {
        $equities = [
            [
                'symbol' => 'AAPL',
                'company_name' => 'Apple Inc.',
                'sector' => 'Technology',
                'current_market_price' => 175.50,
            ],
            [
                'symbol' => 'MSFT',
                'company_name' => 'Microsoft Corporation',
                'sector' => 'Technology',
                'current_market_price' => 420.75,
            ],
            [
                'symbol' => 'GOOGL',
                'company_name' => 'Alphabet Inc.',
                'sector' => 'Technology',
                'current_market_price' => 185.30,
            ],
            [
                'symbol' => 'AMZN',
                'company_name' => 'Amazon.com Inc.',
                'sector' => 'Consumer Cyclical',
                'current_market_price' => 145.80,
            ],
            [
                'symbol' => 'TSLA',
                'company_name' => 'Tesla Inc.',
                'sector' => 'Automotive',
                'current_market_price' => 240.60,
            ],
            [
                'symbol' => 'JPM',
                'company_name' => 'JPMorgan Chase & Co.',
                'sector' => 'Financial',
                'current_market_price' => 165.25,
            ],
            [
                'symbol' => 'V',
                'company_name' => 'Visa Inc.',
                'sector' => 'Financial',
                'current_market_price' => 250.40,
            ],
            [
                'symbol' => 'JNJ',
                'company_name' => 'Johnson & Johnson',
                'sector' => 'Healthcare',
                'current_market_price' => 165.90,
            ],
            [
                'symbol' => 'WMT',
                'company_name' => 'Walmart Inc.',
                'sector' => 'Consumer Defensive',
                'current_market_price' => 175.20,
            ],
            [
                'symbol' => 'PG',
                'company_name' => 'Procter & Gamble Co.',
                'sector' => 'Consumer Defensive',
                'current_market_price' => 165.80,
            ],
        ];

        $this->command->info('Starting equities seeding...');
        
        $inserted = 0;
        $updated = 0;
        
        foreach ($equities as $equity) {
            $existingEquity = DB::table('equities')
                ->where('symbol', $equity['symbol'])
                ->first();
            
            if ($existingEquity) {
                // Update existing
                DB::table('equities')
                    ->where('symbol', $equity['symbol'])
                    ->update([
                        'company_name' => $equity['company_name'],
                        'sector' => $equity['sector'],
                        'current_market_price' => $equity['current_market_price'],
                        'updated_at' => Carbon::now(),
                    ]);
                $updated++;
                $this->command->info("✓ Updated: {$equity['symbol']} - {$equity['company_name']}");
            } else {
                // Insert new
                DB::table('equities')->insert([
                    'symbol' => $equity['symbol'],
                    'company_name' => $equity['company_name'],
                    'sector' => $equity['sector'],
                    'current_market_price' => $equity['current_market_price'],
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
                $inserted++;
                $this->command->info("✓ Inserted: {$equity['symbol']} - {$equity['company_name']}");
            }
        }
        
        $this->command->info('─────────────────────────────────');
        $this->command->info("   Equities Seeding Complete!");
        $this->command->info("   Inserted: {$inserted}");
        $this->command->info("   Updated: {$updated}");
        $this->command->info("   Total: " . ($inserted + $updated));
        $this->command->info('─────────────────────────────────');
    }
}