<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Investment;
use App\Models\Equity;
use App\Models\Order;
use App\Models\Activity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        try {
            $user = auth()->user();
            
            // Get data based on user role
            $data = $this->getDataForUser($user);
            
            return view('layouts.dashboard', $data);

        } catch (\Exception $e) {
            Log::error('Dashboard Error: ' . $e->getMessage());
            
            // Return basic view with user data only
            return view('layouts.dashboard', [
                'user' => auth()->user(),
                'customers' => collect([]),
                'allInvestments' => collect([]),
                'customerStats' => [],
                'topPerformers' => [],
                'worstPerformers' => [],
                'totalPortfolioValue' => 0,
                'totalGainLoss' => 0,
                'recentOrders' => collect([]),
                'holdings' => collect([]),
                'recentActivities' => collect([]),
                'openOrdersCount' => 0,
                'pendingOrdersCount' => 0,
                'todayPnL' => 0,
                'availableMargin' => 0,
                'usedMargin' => 0
            ]);
        }
    }

    private function getDataForUser($user)
    {
        $baseData = [
            'user' => $user,
            'recentActivities' => $this->getRecentActivities($user),
            'openOrdersCount' => Order::where('user_id', $user->id)
                ->whereIn('status', ['PENDING', 'PARTIALLY_FILLED'])
                ->count(),
            'pendingOrdersCount' => Order::where('user_id', $user->id)
                ->where('status', 'PENDING')
                ->count(),
        ];

        // Add role-specific data
        if ($user->isCustomer()) {
            return array_merge($baseData, $this->getCustomerData($user));
        } elseif ($user->isSubBroker()) {
            return array_merge($baseData, $this->getSubBrokerData($user));
        } elseif ($user->isBroker()) {
            return array_merge($baseData, $this->getBrokerData($user));
        } elseif ($user->isAdmin()) {
            return array_merge($baseData, $this->getAdminData($user));
        }

        return $baseData;
    }

    private function getCustomerData($user)
    {
        $investments = Investment::where('customer_id', $user->id)
            ->with('equity')
            ->get();

        $totalPortfolioValue = $investments->sum('market_value');
        $totalGainLoss = $investments->sum('gain_loss');

        // Calculate today's P&L (simplified)
        $todayPnL = $investments->sum(function($investment) {
            // This would need actual logic based on your data structure
            return $investment->gain_loss * 0.01; // Placeholder
        });

        // Get holdings (grouped by equity)
        $holdings = $investments->groupBy('equity_id')->map(function($group) {
            $equity = $group->first()->equity;
            $totalQuantity = $group->sum('face_value');
            $avgPrice = $group->avg('average_price');
            $currentPrice = $equity->current_market_price;
            
            return (object)[
                'equity' => $equity,
                'quantity' => $totalQuantity,
                'average_price' => $avgPrice,
                'investment_value' => $totalQuantity * $avgPrice,
                'current_value' => $totalQuantity * $currentPrice,
                'pnl' => ($totalQuantity * $currentPrice) - ($totalQuantity * $avgPrice),
                'pnl_percentage' => $avgPrice > 0 ? round((($currentPrice - $avgPrice) / $avgPrice) * 100, 2) : 0,
                'day_change' => rand(-5, 5) // Placeholder
            ];
        })->values();

        return [
            'customers' => collect([$user]), // For compatibility with existing view
            'allInvestments' => $investments,
            'customerStats' => $this->calculateCustomerStats(collect([$user])),
            'topPerformers' => $this->getTopPerformers($investments),
            'worstPerformers' => $this->getWorstPerformers($investments),
            'totalPortfolioValue' => $totalPortfolioValue,
            'totalGainLoss' => $totalGainLoss,
            'recentOrders' => Order::where('user_id', $user->id)
                ->with('equity')
                ->latest()
                ->take(5)
                ->get(),
            'holdings' => $holdings,
            'todayPnL' => $todayPnL,
            'availableMargin' => 50000, // Placeholder - calculate based on your logic
            'usedMargin' => 25, // Placeholder
        ];
    }

    private function getSubBrokerData($user)
    {
        // Get customers under this sub-broker
        $customers = Customer::where('parent_id', $user->id)->get();
        $customerIds = $customers->pluck('id');
        
        return [
            'customers' => $customers,
            'totalCustomers' => $customers->count(),
            'kycPending' => $customers->where('kyc_status', 'pending')->count(),
            'activeToday' => $customers->filter(function($customer) {
                return $customer->last_activity_at && $customer->last_activity_at->isToday();
            })->count(),
            'customerActivities' => Activity::whereIn('user_id', $customerIds)
                ->with('customer')
                ->latest()
                ->take(10)
                ->get(),
            'totalPortfolioValue' => Investment::whereIn('customer_id', $customerIds)->sum('market_value'),
            'totalGainLoss' => Investment::whereIn('customer_id', $customerIds)->sum('gain_loss'),
            'recentOrders' => Order::whereIn('user_id', $customerIds)
                ->with('equity', 'user')
                ->latest()
                ->take(5)
                ->get(),
        ];
    }

    private function getBrokerData($user)
    {
        // Get sub-brokers under this broker
        $subBrokers = User::where('parent_id', $user->id)
            ->where('user_type', 'sub_broker')
            ->get();
        
        $subBrokerIds = $subBrokers->pluck('id');
        
        // Get customers under these sub-brokers
        $customers = Customer::whereIn('parent_id', $subBrokerIds)->get();
        $customerIds = $customers->pluck('id');

        return [
            'subBrokerPerformance' => $subBrokers->map(function($subBroker) {
                $customerIds = Customer::where('parent_id', $subBroker->id)->pluck('id');
                $turnover = Investment::whereIn('customer_id', $customerIds)->sum('market_value');
                
                return (object)[
                    'name' => $subBroker->name,
                    'customers_count' => $customerIds->count(),
                    'turnover' => $turnover,
                    'commission' => $turnover * 0.02 // 2% commission
                ];
            }),
            'todayCommission' => 1250.50, // Placeholder
            'weekCommission' => 8750.75, // Placeholder
            'monthCommission' => 35200.00, // Placeholder
            'totalPortfolioValue' => Investment::whereIn('customer_id', $customerIds)->sum('market_value'),
            'totalGainLoss' => Investment::whereIn('customer_id', $customerIds)->sum('gain_loss'),
        ];
    }

    private function getAdminData($user)
    {
        return [
            'totalUsers' => User::count(),
            'totalBrokers' => User::where('user_type', 'broker')->count(),
            'totalSubBrokers' => User::where('user_type', 'sub_broker')->count(),
            'totalCustomers' => User::where('user_type', 'customer')->count(),
            'todayVolume' => Order::whereDate('created_at', today())->sum('total_amount'),
            'pendingBrokers' => User::where('user_type', 'broker')
                ->where('status', 'pending')
                ->count(),
            'pendingSubBrokers' => User::where('user_type', 'sub_broker')
                ->where('status', 'pending')
                ->count(),
            'pendingKYC' => Customer::where('kyc_status', 'pending')->count(),
            'totalPortfolioValue' => Investment::sum('market_value'),
            'totalGainLoss' => Investment::sum('gain_loss'),
        ];
    }

    private function getRecentActivities($user)
    {
        // Get recent activities based on user role
        return Activity::where('user_id', $user->id)
            ->orWhere('related_user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();
    }

    private function calculateCustomerStats($customers)
    {
        $stats = [];
        foreach ($customers as $customer) {
            $investments = Investment::where('customer_id', $customer->id)->get();
            $totalHolding = $investments->sum('holding_value');
            $totalMarket = $investments->sum('market_value');
            $gainLoss = $investments->sum('gain_loss');
            
            $stats[] = [
                'customer' => $customer,
                'investment_count' => $investments->count(),
                'total_holding' => $totalHolding,
                'total_market' => $totalMarket,
                'gain_loss' => $gainLoss,
                'performance' => $totalHolding > 0 ? round(($gainLoss / $totalHolding) * 100, 2) : 0
            ];
        }
        return $stats;
    }

    private function getTopPerformers($investments)
    {
        return $investments->sortByDesc('gain_loss')->take(5)->values();
    }

    private function getWorstPerformers($investments)
    {
        return $investments->sortBy('gain_loss')->take(5)->values();
    }
}