<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use App\Models\Investment;
use App\Models\Equity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display reports index based on user type
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // Date range filter
        $startDate = $request->get('start_date', now()->subDays(30));
        $endDate = $request->get('end_date', now());
        
        $reports = [];
        
        switch ($user->user_type) {
            case 'admin':
                $reports = $this->getAdminReports($startDate, $endDate);
                return view('reports.admin', compact('reports', 'startDate', 'endDate'));
                
            case 'broker':
                $reports = $this->getBrokerReports($user, $startDate, $endDate);
                return view('reports.broker', compact('reports', 'startDate', 'endDate'));
                
            case 'sub_broker':
                $reports = $this->getSubBrokerReports($user, $startDate, $endDate);
                return view('reports.sub_broker', compact('reports', 'startDate', 'endDate'));
                
            case 'customer':
                $reports = $this->getCustomerReports($user, $startDate, $endDate);
                return view('reports.customer', compact('reports', 'startDate', 'endDate'));
                
            default:
                return view('reports.index', compact('reports', 'startDate', 'endDate'));
        }
    }

    /**
     * Get customer reports
     */
    private function getCustomerReports($customer, $startDate, $endDate)
    {
        // For investments, use customer_id
        $investments = Investment::where('customer_id', $customer->id)
                                  ->with('equity')
                                  ->whereBetween('created_at', [$startDate, $endDate])
                                  ->paginate(10);
        
        // For orders, use user_id
        $orders = Order::where('user_id', $customer->id)
                       ->with('equity')
                       ->whereBetween('created_at', [$startDate, $endDate])
                       ->paginate(10);
        
        // Get order statistics - using single quotes for SQL Server
        $orderStats = DB::table('orders')
            ->where('user_id', $customer->id)
            ->select(
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN status = 'FILLED' THEN 1 ELSE 0 END) as completed"),
                DB::raw("SUM(CASE WHEN status = 'PENDING' THEN 1 ELSE 0 END) as pending"),
                DB::raw("SUM(CASE WHEN status = 'CANCELLED' THEN 1 ELSE 0 END) as cancelled"),
                DB::raw("SUM(CASE WHEN status = 'PARTIALLY_FILLED' THEN 1 ELSE 0 END) as partially_filled")
            )
            ->first();
        
        // Get investment statistics
        $investmentStats = DB::table('investments')
            ->where('customer_id', $customer->id)
            ->select(
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(holding_value) as total_holding'),
                DB::raw('SUM(market_value) as total_market'),
                DB::raw('SUM(gain_loss) as total_gain_loss')
            )
            ->first();
        
        return [
            'investments' => $investments,
            'orders' => $orders,
            'order_stats' => $orderStats,
            'investment_stats' => $investmentStats,
        ];
    }

    /**
     * Get sub-broker reports
     */
    private function getSubBrokerReports($subBroker, $startDate, $endDate)
    {
        // Get customers under this sub-broker
        $customerIds = User::where('user_type', 'customer')
                           ->where('parent_id', $subBroker->id)
                           ->pluck('id');
        
        // Investment summary using customer_id
        $investments = Investment::whereIn('customer_id', $customerIds)
                                  ->with(['customer', 'equity'])
                                  ->whereBetween('created_at', [$startDate, $endDate])
                                  ->paginate(15);
        
        // Orders summary using user_id
        $orders = Order::whereIn('user_id', $customerIds)
                       ->with(['user', 'equity'])
                       ->whereBetween('created_at', [$startDate, $endDate])
                       ->paginate(15);
        
        // Overall statistics
        $overallStats = DB::table('investments')
            ->whereIn('customer_id', $customerIds)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('COUNT(*) as total_investments'),
                DB::raw('SUM(market_value) as total_value'),
                DB::raw('SUM(gain_loss) as total_gain_loss')
            )
            ->first();
        
        // Customer performance
        $customerPerformance = User::whereIn('id', $customerIds)
            ->get()
            ->map(function($customer) use ($startDate, $endDate) {
                $investments = Investment::where('customer_id', $customer->id)
                                         ->whereBetween('created_at', [$startDate, $endDate])
                                         ->get();
                
                $orders = Order::where('user_id', $customer->id)
                               ->whereBetween('created_at', [$startDate, $endDate])
                               ->get();
                
                return [
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'investments_count' => $investments->count(),
                    'orders_count' => $orders->count(),
                    'total_investment' => $investments->sum('market_value'),
                    'total_gain_loss' => $investments->sum('gain_loss'),
                ];
            });
        
        // Summary statistics
        $summary = [
            'total_customers' => $customerIds->count(),
            'total_investments' => $overallStats->total_investments ?? 0,
            'total_investment_value' => $overallStats->total_value ?? 0,
            'total_gain_loss' => $overallStats->total_gain_loss ?? 0,
        ];
        
        return [
            'investments' => $investments,
            'orders' => $orders,
            'customerPerformance' => $customerPerformance,
            'summary' => $summary,
        ];
    }

    /**
     * Get broker reports
     */
    private function getBrokerReports($broker, $startDate, $endDate)
    {
        // Get sub-brokers under this broker
        $subBrokerIds = User::where('user_type', 'sub_broker')
                            ->where('parent_id', $broker->id)
                            ->pluck('id');
        
        // Get customers under these sub-brokers
        $customerIds = User::where('user_type', 'customer')
                           ->whereIn('parent_id', $subBrokerIds)
                           ->pluck('id');
        
        // Investment summary
        $investments = Investment::whereIn('customer_id', $customerIds)
                                  ->with(['customer', 'equity'])
                                  ->whereBetween('created_at', [$startDate, $endDate])
                                  ->paginate(15);
        
        // Orders summary
        $orders = Order::whereIn('user_id', $customerIds)
                       ->with(['user', 'equity'])
                       ->whereBetween('created_at', [$startDate, $endDate])
                       ->paginate(15);
        
        // Overall statistics
        $overallStats = DB::table('investments')
            ->whereIn('customer_id', $customerIds)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('COUNT(*) as total_investments'),
                DB::raw('SUM(market_value) as total_value'),
                DB::raw('SUM(gain_loss) as total_gain_loss')
            )
            ->first();
        
        // Sub-broker performance
        $subBrokerPerformance = User::whereIn('id', $subBrokerIds)
            ->get()
            ->map(function($subBroker) use ($startDate, $endDate) {
                $customerIds = User::where('user_type', 'customer')
                                   ->where('parent_id', $subBroker->id)
                                   ->pluck('id');
                
                $stats = DB::table('investments')
                    ->whereIn('customer_id', $customerIds)
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->select(
                        DB::raw('COUNT(*) as investments_count'),
                        DB::raw('SUM(market_value) as total_value'),
                        DB::raw('SUM(gain_loss) as total_gain_loss')
                    )
                    ->first();
                
                return [
                    'name' => $subBroker->name,
                    'email' => $subBroker->email,
                    'customers_count' => $customerIds->count(),
                    'investments_count' => $stats->investments_count ?? 0,
                    'total_value' => $stats->total_value ?? 0,
                    'total_gain_loss' => $stats->total_gain_loss ?? 0,
                    'total_commission' => ($stats->total_value ?? 0) * 0.02, // 2% commission
                ];
            });
        
        // Summary statistics
        $summary = [
            'total_sub_brokers' => $subBrokerIds->count(),
            'total_customers' => $customerIds->count(),
            'total_investments' => $overallStats->total_investments ?? 0,
            'total_investment_value' => $overallStats->total_value ?? 0,
            'total_gain_loss' => $overallStats->total_gain_loss ?? 0,
        ];
        
        return [
            'investments' => $investments,
            'orders' => $orders,
            'subBrokerPerformance' => $subBrokerPerformance,
            'summary' => $summary,
        ];
    }

    /**
     * Get admin reports
     */
    private function getAdminReports($startDate, $endDate)
    {
        // System-wide statistics
        $totalUsers = User::count();
        $totalBrokers = User::where('user_type', 'broker')->count();
        $totalSubBrokers = User::where('user_type', 'sub_broker')->count();
        $totalCustomers = User::where('user_type', 'customer')->count();
        
        // Investment statistics
        $investments = Investment::with(['customer', 'equity'])
                                  ->whereBetween('created_at', [$startDate, $endDate])
                                  ->paginate(15);
        
        $investmentStats = DB::table('investments')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('COUNT(*) as total_investments'),
                DB::raw('SUM(market_value) as total_value'),
                DB::raw('SUM(gain_loss) as total_gain_loss')
            )
            ->first();
        
        // Order statistics
        $orders = Order::with(['user', 'equity'])
                       ->whereBetween('created_at', [$startDate, $endDate])
                       ->paginate(15);
        
        $orderStats = DB::table('orders')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN status = 'FILLED' THEN 1 ELSE 0 END) as completed"),
                DB::raw("SUM(CASE WHEN status = 'PENDING' THEN 1 ELSE 0 END) as pending"),
                DB::raw("SUM(CASE WHEN status = 'CANCELLED' THEN 1 ELSE 0 END) as cancelled"),
                DB::raw("SUM(CASE WHEN status = 'PARTIALLY_FILLED' THEN 1 ELSE 0 END) as partially_filled"),
                DB::raw('SUM(total_value) as total_value')
            )
            ->first();
        
        // Sector performance
        $sectorPerformance = DB::table('investments')
            ->join('equities', 'investments.equity_id', '=', 'equities.id')
            ->whereBetween('investments.created_at', [$startDate, $endDate])
            ->select(
                'equities.sector',
                DB::raw('COUNT(*) as investment_count'),
                DB::raw('SUM(investments.market_value) as total_value'),
                DB::raw('SUM(investments.gain_loss) as total_gain_loss')
            )
            ->groupBy('equities.sector')
            ->get();
        
        // Recent users
        $recentUsers = User::latest()->take(10)->get();
        
        return [
            'totalUsers' => $totalUsers,
            'totalBrokers' => $totalBrokers,
            'totalSubBrokers' => $totalSubBrokers,
            'totalCustomers' => $totalCustomers,
            'investments' => $investments,
            'investmentStats' => $investmentStats,
            'orders' => $orders,
            'orderStats' => $orderStats,
            'sectorPerformance' => $sectorPerformance,
            'recentUsers' => $recentUsers,
        ];
    }

    /**
     * Customer reports endpoint
     */
    public function customerReports(Request $request)
    {
        $user = auth()->user();
        
        if ($user->user_type !== 'customer') {
            abort(403, 'Unauthorized access.');
        }
        
        $startDate = $request->get('start_date', now()->subDays(30));
        $endDate = $request->get('end_date', now());
        
        $reports = $this->getCustomerReports($user, $startDate, $endDate);
        
        return view('reports.customer', compact('reports', 'startDate', 'endDate'));
    }

    /**
     * Sub-broker reports endpoint
     */
    public function subBrokerReports(Request $request)
    {
        $user = auth()->user();
        
        if ($user->user_type !== 'sub_broker') {
            abort(403, 'Unauthorized access.');
        }
        
        $startDate = $request->get('start_date', now()->subDays(30));
        $endDate = $request->get('end_date', now());
        
        $reports = $this->getSubBrokerReports($user, $startDate, $endDate);
        
        return view('reports.sub_broker', compact('reports', 'startDate', 'endDate'));
    }

    /**
     * Broker reports endpoint
     */
    public function brokerReports(Request $request)
    {
        $user = auth()->user();
        
        if ($user->user_type !== 'broker') {
            abort(403, 'Unauthorized access.');
        }
        
        $startDate = $request->get('start_date', now()->subDays(30));
        $endDate = $request->get('end_date', now());
        
        $reports = $this->getBrokerReports($user, $startDate, $endDate);
        
        return view('reports.broker', compact('reports', 'startDate', 'endDate'));
    }

    /**
     * Admin reports endpoint
     */
    public function adminReports(Request $request)
    {
        $user = auth()->user();
        
        if ($user->user_type !== 'admin') {
            abort(403, 'Unauthorized access.');
        }
        
        $startDate = $request->get('start_date', now()->subDays(30));
        $endDate = $request->get('end_date', now());
        
        $reports = $this->getAdminReports($startDate, $endDate);
        
        return view('reports.admin', compact('reports', 'startDate', 'endDate'));
    }
}