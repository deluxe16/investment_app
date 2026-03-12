@extends('layouts.app')

@section('title', 'Trading Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2><i class="bi bi-speedometer2"></i> Trading Dashboard</h2>
    </div>
    <div class="col text-end">
        <a href="{{ route('orders.create') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-cart-plus"></i> Place Order
        </a>
    </div>
</div>

<!-- Portfolio Summary -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6>Total Investment</h6>
                <h3>${{ number_format($totalInvestment, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6>Current Value</h6>
                <h3>${{ number_format($currentValue, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6>Total P&L</h6>
                <h3 class="{{ $totalPnL >= 0 ? 'text-white' : 'text-warning' }}">
                    ${{ number_format($totalPnL, 2) }}
                </h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h6>Available Balance</h6>
                <h3>${{ number_format($availableBalance, 2) }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Holdings -->
<div class="card mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">My Holdings</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Symbol</th>
                        <th>Quantity</th>
                        <th>Avg Price</th>
                        <th>LTP</th>
                        <th>Investment</th>
                        <th>Current Value</th>
                        <th>P&L</th>
                        <th>P&L %</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($holdings as $holding)
                    <tr>
                        <td><strong>{{ $holding['symbol'] }}</strong></td>
                        <td>{{ $holding['quantity'] }}</td>
                        <td>${{ number_format($holding['avg_price'], 2) }}</td>
                        <td>${{ number_format($holding['ltp'], 2) }}</td>
                        <td>${{ number_format($holding['investment'], 2) }}</td>
                        <td>${{ number_format($holding['current_value'], 2) }}</td>
                        <td class="{{ $holding['pnl'] >= 0 ? 'positive' : 'negative' }}">
                            ${{ number_format($holding['pnl'], 2) }}
                        </td>
                        <td class="{{ $holding['pnl_percentage'] >= 0 ? 'positive' : 'negative' }}">
                            {{ number_format($holding['pnl_percentage'], 2) }}%
                        </td>
                        <td>
                            <a href="{{ route('orders.create', ['symbol' => $holding['symbol']]) }}" 
                               class="btn btn-sm btn-success">Buy</a>
                            <a href="{{ route('orders.create', ['symbol' => $holding['symbol'], 'type' => 'SELL']) }}" 
                               class="btn btn-sm btn-danger">Sell</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Recent Orders</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Symbol</th>
                                <th>Type</th>
                                <th>Qty</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                            <tr>
                                <td>{{ $order['order_number'] }}</td>
                                <td>{{ $order['equity']['symbol'] }}</td>
                                <td>
                                    <span class="badge bg-{{ $order['order_type'] === 'BUY' ? 'success' : 'danger' }}">
                                        {{ $order['order_type'] }}
                                    </span>
                                </td>
                                <td>{{ $order['quantity'] }}</td>
                                <td>
                                    <span class="badge bg-{{ $order['status'] === 'FILLED' ? 'success' : 'warning' }}">
                                        {{ $order['status'] }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Portfolio Chart -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Portfolio Distribution</h5>
            </div>
            <div class="card-body">
                <canvas id="portfolioChart" style="height: 300px;"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('portfolioChart').getContext('2d');
    
    @php
        $chartLabels = [];
        $chartData = [];
        foreach($holdings as $holding) {
            $chartLabels[] = $holding['symbol'];
            $chartData[] = $holding['current_value'];
        }
    @endphp

    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                data: {!! json_encode($chartData) !!},
                backgroundColor: [
                    '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF',
                    '#FF9F40', '#FF6384', '#C9CBCF', '#4BC0C0', '#FFCE56'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>
@endpush