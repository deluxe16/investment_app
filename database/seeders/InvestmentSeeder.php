<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Investment;
use App\Models\Customer; // Change from User to Customer
use App\Models\Equity;
use Carbon\Carbon;

class InvestmentSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Starting investments seeding...');
        
        // Get all customers from customers table
        $customers = Customer::all(); // Change from User::where('user_type', 'customer')
        $equities = Equity::all();

        if ($customers->isEmpty()) {
            $this->command->error('No customers found! Please seed customers first.');
            $this->command->info('Customers table is empty. Run your customer seeder first.');
            return;
        }

        if ($equities->isEmpty()) {
            $this->command->error('No equities found! Please seed equities first.');
            return;
        }

        $this->command->info("Found {$customers->count()} customers and {$equities->count()} equities");
        
        $inserted = 0;
        $skipped = 0;

        foreach ($customers as $customer) {
            $this->command->info("Creating investments for customer: {$customer->name}");
            
            // Each customer gets 3-6 random investments
            $numInvestments = rand(3, 6);
            $randomEquities = $equities->random(min($numInvestments, $equities->count()));
            
            foreach ($randomEquities as $equity) {
                // Check if investment already exists for this customer and equity
                $exists = Investment::where('customer_id', $customer->id)
                    ->where('equity_id', $equity->id)
                    ->exists();
                
                if ($exists) {
                    $this->command->info("  ↪ Skipped: {$equity->symbol} (already exists)");
                    $skipped++;
                    continue;
                }
                
                // Generate random investment data
                $faceValue = rand(10, 100) * 10; // 100 to 1000
                
                // Average price varies between 70% and 130% of current market price
                $avgPriceMultiplier = 0.7 + (rand(0, 60) / 100);
                $avgPrice = round($equity->current_market_price * $avgPriceMultiplier, 2);
                
                $marketPrice = $equity->current_market_price;
                
                // Calculate derived values
                $holdingValue = $faceValue * $avgPrice;
                $marketValue = $faceValue * $marketPrice;
                $gainLoss = $marketValue - $holdingValue;
                
                // Random purchase date within last 12 months
                $purchaseDate = Carbon::now()->subDays(rand(30, 365));
                
                // Create investment
                Investment::create([
                    'customer_id' => $customer->id,
                    'equity_id' => $equity->id,
                    'face_value' => $faceValue,
                    'average_price' => $avgPrice,
                    'market_price' => $marketPrice,
                    'holding_value' => $holdingValue,
                    'market_value' => $marketValue,
                    'gain_loss' => $gainLoss,
                    'purchase_date' => $purchaseDate,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
                
                $inserted++;
                $this->command->info("  ✓ Added: {$equity->symbol} - Face: {$faceValue}, Avg: \${$avgPrice}, P&L: \${$gainLoss}");
            }
        }

        // Calculate summary statistics
        $totalInvestments = Investment::count();
        $totalValue = Investment::sum('market_value');
        $totalGainLoss = Investment::sum('gain_loss');
        $profitableCount = Investment::where('gain_loss', '>', 0)->count();
        $losingCount = Investment::where('gain_loss', '<', 0)->count();

        $this->command->info('─────────────────────────────────');
        $this->command->info('   Investments Seeding Complete!');
        $this->command->info('─────────────────────────────────');
        $this->command->info("   New Investments: {$inserted}");
        $this->command->info("   Skipped (duplicates): {$skipped}");
        $this->command->info("   Total Investments: {$totalInvestments}");
        $this->command->info("   Total Portfolio Value: $" . number_format($totalValue, 2));
        $this->command->info("   Total Gain/Loss: $" . number_format($totalGainLoss, 2));
        $this->command->info("   Profitable Investments: {$profitableCount}");
        $this->command->info("   Losing Investments: {$losingCount}");
        $this->command->info('─────────────────────────────────');
    }
}