@extends('layouts.app')

@section('title', 'Broker Reports')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2><i class="bi bi-graph-up"></i> Broker Reports</h2>
        </div>
        <div class="col text-end">
            <form method="GET" action="{{ route('reports.index') }}" class="row g-2">
                <div class="col-md-4">
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                </div>
                <div class="col-md-4">
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6>Total Sub-Brokers</h6>
                    <h3>{{ $reports['summary']['total_sub_brokers'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6>Total Customers</h6>
                    <h3>{{ $reports['summary']['total_customers'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6>Total Investments</h6>
                    <h3>${{ number_format($reports['summary']['total_investment_value'], 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6>Total P&L</h6>
                    <h3 class="{{ $reports['summary']['total_gain_loss'] >= 0 ? 'text-white' : 'text-danger' }}">
                        ${{ number_format($reports['summary']['total_gain_loss'], 2) }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Sub-Broker Performance -->
    <div class="card mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Sub-Broker Performance</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Sub-Broker</th>
                            <th>Customers</th>
                            <th>Investments</th>
                            <th>Total Value</th>
                            <th>P&L</th>
                            <th>Commission</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reports['subBrokerPerformance'] as $performance)
                        <tr>
                            <td>{{ $performance['name'] }}</td>
                            <td>{{ $performance['customers_count'] }}</td>
                            <td>{{ $performance['investments_count'] }}</td>
                            <td>${{ number_format($performance['total_value'], 2) }}</td>
                            <td class="{{ $performance['total_gain_loss'] >= 0 ? 'text-success' : 'text-danger' }}">
                                ${{ number_format($performance['total_gain_loss'], 2) }}
                            </td>
                            <td class="text-success">${{ number_format($performance['total_commission'], 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0">Recent Orders</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Equity</th>
                            <th>Type</th>
                            <th>Quantity</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports['orders'] as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->user->name ?? 'N/A' }}</td>
                            <td>{{ $order->equity->symbol ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-{{ $order->order_type === 'BUY' ? 'success' : 'danger' }}">
                                    {{ $order->order_type }}
                                </span>
                            </td>
                            <td>{{ $order->quantity }}</td>
                            <td>${{ number_format($order->total_value, 2) }}</td>
                            <td>
                                @if($order->status === 'FILLED')
                                    <span class="badge bg-success">Filled</span>
                                @elseif($order->status === 'PENDING')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($order->status === 'CANCELLED')
                                    <span class="badge bg-danger">Cancelled</span>
                                @else
                                    <span class="badge bg-info">{{ $order->status }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">No orders found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $reports['orders']->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection