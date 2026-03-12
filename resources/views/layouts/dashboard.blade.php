@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    .stat-card {
        transition: transform 0.3s;
        border: none;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        border-radius: 10px;
        overflow: hidden;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    }
    .positive {
        color: #28a745;
        font-weight: 600;
    }
    .negative {
        color: #dc3545;
        font-weight: 600;
    }
    .progress {
        height: 8px;
        border-radius: 4px;
    }
    .feature-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        margin-right: 12px;
    }
    .quick-action-card {
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 15px;
        transition: all 0.3s;
        cursor: pointer;
        text-align: center;
        background: white;
    }
    .quick-action-card:hover {
        border-color: #0d6efd;
        box-shadow: 0 4px 12px rgba(13,110,253,0.1);
        transform: translateY(-2px);
    }
    .quick-action-card i {
        font-size: 24px;
        color: #0d6efd;
        margin-bottom: 8px;
    }
    .activity-timeline {
        position: relative;
        padding-left: 30px;
    }
    .activity-timeline:before {
        content: '';
        position: absolute;
        left: 10px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e9ecef;
    }
    .activity-item {
        position: relative;
        padding-bottom: 20px;
    }
    .activity-item:before {
        content: '';
        position: absolute;
        left: -20px;
        top: 5px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #0d6efd;
        border: 2px solid white;
        box-shadow: 0 0 0 2px rgba(13,110,253,0.2);
    }
    .activity-item.buy:before { background: #28a745; }
    .activity-item.sell:before { background: #dc3545; }
    .badge-pending { background: #ffc107; color: #000; }
    .badge-executed { background: #28a745; color: #fff; }
    .badge-cancelled { background: #dc3545; color: #fff; }
    .badge-partial { background: #17a2b8; color: #fff; }
</style>
@endpush

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2><i class="bi bi-speedometer2"></i> Portfolio Dashboard</h2>
        <p class="text-muted">Welcome back, {{ auth()->user()->name }}! Here's your real-time portfolio overview</p>
    </div>
    <div class="col text-end">
        <span class="badge bg-primary p-2">
            <i class="bi bi-clock"></i> Last Updated: {{ now()->format('d M Y H:i:s') }}
        </span>
    </div>
</div>

<!-- User Role Badge -->
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-info d-flex align-items-center">
            <i class="bi bi-person-badge fs-4 me-3"></i>
            <div>
                <strong>Logged in as: {{ ucfirst(auth()->user()->user_type) }}</strong>
                @if(auth()->user()->isBroker())
                    <span class="ms-3 badge bg-warning">Commission Rate: 2.5%</span>
                @elseif(auth()->user()->isSubBroker())
                    <span class="ms-3 badge bg-info">Customers: {{ $customers->count() ?? 0 }}</span>
                @endif
                @if(auth()->user()->kyc_status === 'pending')
                    <span class="ms-3 badge bg-warning">KYC Pending</span>
                @elseif(auth()->user()->kyc_status === 'approved')
                    <span class="ms-3 badge bg-success">KYC Approved</span>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions Row -->
<div class="row mb-4">
    <div class="col-12">
        <h5 class="mb-3"><i class="bi bi-lightning-charge"></i> Quick Actions</h5>
    </div>
    <div class="col-md-2">
        <div class="quick-action-card" onclick="window.location.href='{{ route('orders.create') }}'">
            <i class="bi bi-cart-plus"></i>
            <h6>Place Order</h6>
            <small class="text-muted">Buy/Sell</small>
        </div>
    </div>
    <div class="col-md-2">
        <div class="quick-action-card" onclick="window.location.href='{{ route('investments.create') }}'">
            <i class="bi bi-cash-stack"></i>
            <h6>New Investment</h6>
            <small class="text-muted">Add funds</small>
        </div>
    </div>
    @if(auth()->user()->isSubBroker())
    <div class="col-md-2">
        <div class="quick-action-card" onclick="window.location.href='{{ route('sub-broker.customers.index') }}'">
            <i class="bi bi-person-plus"></i>
            <h6>Add Customer</h6>
            <small class="text-muted">KYC required</small>
        </div>
    </div>
    @endif
    @if(auth()->user()->isBroker())
    <div class="col-md-2">
        <div class="quick-action-card" onclick="window.location.href='{{ route('broker.sub-brokers.index') }}'">
            <i class="bi bi-people"></i>
            <h6>Sub-Brokers</h6>
            <small class="text-muted">Manage team</small>
        </div>
    </div>
    @endif
    <div class="col-md-2">
        <div class="quick-action-card" onclick="window.location.href='{{ route('reports.index') }}'">
            <i class="bi bi-graph-up"></i>
            <h6>Reports</h6>
            <small class="text-muted">Performance</small>
        </div>
    </div>
    <div class="col-md-2">
        <div class="quick-action-card" onclick="window.location.href='{{ route('profile.show') }}'">
            <i class="bi bi-gear"></i>
            <h6>Settings</h6>
            <small class="text-muted">Profile & KYC</small>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Portfolio Value</h6>
                        <h3>${{ number_format($totalPortfolioValue ?? 0, 2) }}</h3>
                        <small class="opacity-75">▼ 2.3% from yesterday</small>
                    </div>
                    <i class="bi bi-briefcase-fill fs-1"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Today's P&L</h6>
                        <h3>${{ number_format($todayPnL ?? 0, 2) }}</h3>
                        <small class="opacity-75">Realized + Unrealized</small>
                    </div>
                    <i class="bi bi-graph-up-arrow fs-1"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Open Orders</h6>
                        <h3>{{ $openOrdersCount ?? 0 }}</h3>
                        <small class="opacity-75">{{ $pendingOrdersCount ?? 0 }} pending</small>
                    </div>
                    <i class="bi bi-clock-history fs-1"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Available Margin</h6>
                        <h3>${{ number_format($availableMargin ?? 0, 2) }}</h3>
                        <small class="opacity-75">Used: {{ $usedMargin ?? 0 }}%</small>
                    </div>
                    <i class="bi bi-cash-stack fs-1"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Dashboard Content -->
<div class="row">
    <!-- Left Column - Trading & Portfolio -->
    <div class="col-md-8">
        <!-- Order Book -->
        <div class="card mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-journal-text"></i> Recent Orders</h5>
                <div>
                    <span class="badge bg-primary me-2">Market: 3</span>
                    <span class="badge bg-secondary me-2">Limit: 5</span>
                    <span class="badge bg-info">SL: 2</span>
                    <a href="{{ route('orders.index') }}" class="btn btn-sm btn-link">View All</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Symbol</th>
                                <th>Type</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Validity</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders ?? [] as $order)
                            <tr>
                                <td><small>#{{ $order->order_number }}</small></td>
                                <td>
                                    <strong>{{ $order->equity->symbol }}</strong>
                                    <br>
                                    <small>{{ $order->order_type }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $order->type === 'BUY' ? 'success' : 'danger' }}">
                                        {{ $order->type }}
                                    </span>
                                </td>
                                <td>{{ $order->quantity }}</td>
                                <td>${{ number_format($order->price, 2) }}</td>
                                <td>
                                    @switch($order->status)
                                        @case('PENDING')
                                            <span class="badge badge-pending">Pending</span>
                                            @break
                                        @case('EXECUTED')
                                            <span class="badge badge-executed">Executed</span>
                                            @break
                                        @case('PARTIALLY_FILLED')
                                            <span class="badge badge-partial">Partial</span>
                                            @break
                                        @case('CANCELLED')
                                            <span class="badge badge-cancelled">Cancelled</span>
                                            @break
                                        @default
                                            <span class="badge bg-secondary">{{ $order->status }}</span>
                                    @endswitch
                                </td>
                                <td>
                                    @if($order->validity === 'DAY')
                                        <span class="badge bg-secondary">Day</span>
                                    @elseif($order->validity === 'IOC')
                                        <span class="badge bg-warning">IOC</span>
                                    @elseif($order->validity === 'GTC')
                                        <span class="badge bg-info">GTC</span>
                                    @else
                                        <span class="badge bg-dark">GTD</span>
                                    @endif
                                </td>
                                <td>
                                    @if(in_array($order->status, ['PENDING', 'PARTIALLY_FILLED']))
                                        <button class="btn btn-sm btn-danger" onclick="cancelOrder({{ $order->id }})">
                                            <i class="bi bi-x-circle"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="bi bi-inbox fs-2 d-block mb-2 text-muted"></i>
                                    <p class="text-muted">No orders yet</p>
                                    <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">
                                        Place First Order
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Holdings/Positions -->
        <div class="card mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-pie-chart"></i> Current Holdings</h5>
                <span class="badge bg-success">Real-time P&L</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Symbol</th>
                                <th>Quantity</th>
                                <th>Avg Price</th>
                                <th>LTP</th>
                                <th>Investment</th>
                                <th>Current Value</th>
                                <th>P&L</th>
                                <th>Day Change</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($holdings ?? [] as $holding)
                            <tr>
                                <td><strong>{{ $holding->equity->symbol }}</strong></td>
                                <td>{{ $holding->quantity }}</td>
                                <td>${{ number_format($holding->average_price, 2) }}</td>
                                <td>${{ number_format($holding->equity->current_market_price, 2) }}</td>
                                <td>${{ number_format($holding->investment_value, 2) }}</td>
                                <td>${{ number_format($holding->current_value, 2) }}</td>
                                <td class="{{ $holding->pnl >= 0 ? 'positive' : 'negative' }}">
                                    ${{ number_format($holding->pnl, 2) }}
                                    <br>
                                    <small>{{ $holding->pnl_percentage }}%</small>
                                </td>
                                <td>
                                    <span class="{{ $holding->day_change >= 0 ? 'positive' : 'negative' }}">
                                        {{ $holding->day_change }}%
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">No holdings yet</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column - User Specific Content -->
    <div class="col-md-4">
        <!-- User Role Specific Cards -->
        @if(auth()->user()->isCustomer())
            <!-- KYC Status Card -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-shield-check"></i> KYC Status</h5>
                </div>
                <div class="card-body">
                    @if(auth()->user()->kyc_status === 'approved')
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle-fill"></i> KYC Verified
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Trading Limit</span>
                            <strong>$50,000</strong>
                        </div>
                        <div class="progress mt-2">
                            <div class="progress-bar bg-success" style="width: 60%"></div>
                        </div>
                        <small class="text-muted">Used: $30,000</small>
                    @else
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle-fill"></i> KYC Pending
                        </div>
                        <p class="text-muted small">Complete KYC to start trading</p>
                        <a href="{{ route('profile.kyc') }}" class="btn btn-primary btn-sm w-100">
                            Upload Documents
                        </a>
                    @endif
                </div>
            </div>
        @endif

        @if(auth()->user()->isSubBroker())
            <!-- Sub-Broker Summary -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-people"></i> Customer Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Customers</span>
                        <strong>{{ $totalCustomers ?? 0 }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>KYC Pending</span>
                        <strong>{{ $kycPending ?? 0 }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Active Today</span>
                        <strong>{{ $activeToday ?? 0 }}</strong>
                    </div>
                    <a href="{{ route('sub-broker.customers.index') }}" class="btn btn-outline-primary btn-sm w-100">
                        Manage Customers
                    </a>
                </div>
            </div>

            <!-- Recent Customer Activity -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-activity"></i> Customer Activity</h5>
                </div>
                <div class="card-body">
                    @forelse($customerActivities ?? [] as $activity)
                        <div class="activity-timeline">
                            <div class="activity-item {{ strtolower($activity->type) }}">
                                <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                                <p class="mb-0">
                                    <strong>{{ $activity->customer->name }}</strong>
                                    {{ $activity->description }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center">No recent activity</p>
                    @endforelse
                </div>
            </div>
        @endif

        @if(auth()->user()->isBroker())
            <!-- Broker Commission Card -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-cash-stack"></i> Commission Overview</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Today's Commission</span>
                        <strong class="positive">${{ number_format($todayCommission ?? 0, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>This Week</span>
                        <strong class="positive">${{ number_format($weekCommission ?? 0, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>This Month</span>
                        <strong class="positive">${{ number_format($monthCommission ?? 0, 2) }}</strong>
                    </div>
                    <div class="progress mb-3">
                        <div class="progress-bar bg-success" style="width: 75%"></div>
                    </div>
                    <a href="{{ route('broker.reports') }}" class="btn btn-outline-primary btn-sm w-100">
                        View Full Report
                    </a>
                </div>
            </div>

            <!-- Sub-Broker Performance -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Sub-Broker Performance</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Customers</th>
                                    <th>Turnover</th>
                                    <th>Commission</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($subBrokerPerformance ?? [] as $performance)
                                <tr>
                                    <td>{{ $performance->name }}</td>
                                    <td>{{ $performance->customers_count }}</td>
                                    <td>${{ number_format($performance->turnover, 0) }}</td>
                                    <td class="positive">${{ number_format($performance->commission, 0) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">No sub-brokers</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        @if(auth()->user()->isAdmin())
            <!-- Admin System Overview -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-server"></i> System Overview</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Users</span>
                        <strong>{{ $totalUsers ?? 0 }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Brokers</span>
                        <strong>{{ $totalBrokers ?? 0 }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Sub-Brokers</span>
                        <strong>{{ $totalSubBrokers ?? 0 }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Customers</span>
                        <strong>{{ $totalCustomers ?? 0 }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Today's Volume</span>
                        <strong>${{ number_format($todayVolume ?? 0, 2) }}</strong>
                    </div>
                    <a href="{{ route('admin.reports') }}" class="btn btn-outline-primary btn-sm w-100">
                        View System Reports
                    </a>
                </div>
            </div>

            <!-- Pending Approvals -->
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Pending Approvals</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Broker Applications</span>
                        <span class="badge bg-warning">{{ $pendingBrokers ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Sub-Broker Applications</span>
                        <span class="badge bg-warning">{{ $pendingSubBrokers ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>KYC Verifications</span>
                        <span class="badge bg-warning">{{ $pendingKYC ?? 0 }}</span>
                    </div>
                    <a href="{{ route('admin.approvals') }}" class="btn btn-outline-warning btn-sm w-100">
                        Review Approvals
                    </a>
                </div>
            </div>
        @endif

        <!-- Recent Activity Log (All Users) -->
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-clock"></i> Recent Activity</h5>
            </div>
            <div class="card-body">
                <div class="activity-timeline">
                    @forelse($recentActivities ?? [] as $activity)
                    <div class="activity-item">
                        <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                        <p class="mb-0">
                            <i class="bi bi-{{ $activity->icon }} me-1"></i>
                            {{ $activity->description }}
                            @if($activity->ip_address)
                                <br>
                                <small class="text-muted">IP: {{ $activity->ip_address }}</small>
                            @endif
                        </p>
                    </div>
                    @empty
                    <p class="text-muted text-center">No recent activity</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Additional Security Info -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card bg-light">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <small class="text-muted">
                            <i class="bi bi-shield-lock"></i> Last Login: {{ auth()->user()->last_login_at?->diffForHumans() ?? 'First login' }}
                        </small>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">
                            <i class="bi bi-laptop"></i> Device: {{ auth()->user()->last_user_agent ?? 'Unknown' }}
                        </small>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">
                            <i class="bi bi-globe"></i> IP: {{ auth()->user()->last_ip ?? request()->ip() }}
                        </small>
                    </div>
                    <div class="col-md-3 text-end">
                        <a href="{{ route('logout') }}" class="btn btn-sm btn-outline-danger"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Cancel Order Function
function cancelOrder(orderId) {
    Swal.fire({
        title: 'Cancel Order?',
        text: 'Are you sure you want to cancel this order?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, cancel it'
    }).then((result) => {
        if (result.isConfirmed) {
            // Submit cancellation
            fetch(`/orders/${orderId}/cancel`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Cancelled!', 'Order has been cancelled.', 'success')
                        .then(() => location.reload());
                } else {
                    Swal.fire('Error!', 'Failed to cancel order.', 'error');
                }
            });
        }
    });
}

// Real-time price updates (simulated)
setInterval(() => {
    // You can implement real-time price updates here
    console.log('Updating prices...');
}, 30000);
</script>
@endpush