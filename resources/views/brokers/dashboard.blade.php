@extends('layouts.app')

@section('title', 'Broker Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2><i class="bi bi-briefcase-fill"></i> Broker Dashboard</h2>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6>Total Sub-Brokers</h6>
                <h3>{{ $totalSubBrokers }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6>Total Customers</h6>
                <h3>{{ $totalCustomers }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6>Today's Turnover</h6>
                <h3>${{ number_format($todayTurnover, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h6>Pending Approvals</h6>
                <h3>{{ $pendingApprovals }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Sub-Brokers Performance -->
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Sub-Brokers Performance</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Customers</th>
                                <th>Turnover</th>
                                <th>Commission</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($subBrokers as $subBroker)
                            <tr>
                                <td>{{ $subBroker['name'] }}</td>
                                <td>{{ $subBroker['customers_count'] }}</td>
                                <td>${{ number_format($subBroker['turnover'], 2) }}</td>
                                <td>${{ number_format($subBroker['commission'], 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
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
                                <th>Customer</th>
                                <th>Value</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                            <tr>
                                <td>{{ $order['order_number'] }}</td>
                                <td>{{ $order['user']['name'] }}</td>
                                <td>${{ number_format($order['total_value'], 2) }}</td>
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
</div>
@endsectionw