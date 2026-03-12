@extends('layouts.app')

@section('title', 'Sub-Broker Reports')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2><i class="bi bi-graph-up"></i> Sub-Broker Reports</h2>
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
                    <h6>Total Customers</h6>
                    <h3>{{ $reports['summary']['total_customers'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6>Total Investments</h6>
                    <h3>{{ $reports['summary']['total_investments'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6>Portfolio Value</h6>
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

    <!-- Customer Performance -->
    <div class="card mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Customer Performance</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Investments</th>
                            <th>Orders</th>
                            <th>Total Investment</th>
                            <th>P&L</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reports['customerPerformance'] as $performance)
                        <tr>
                            <td>{{ $performance['name'] }}</td>
                            <td>{{ $performance['email'] }}</td>
                            <td>{{ $performance['investments_count'] }}</td>
                            <td>{{ $performance['orders_count'] }}</td>
                            <td>${{ number_format($performance['total_investment'], 2) }}</td>
                            <td class="{{ $performance['total_gain_loss'] >= 0 ? 'text-success' : 'text-danger' }}">
                                ${{ number_format($performance['total_gain_loss'], 2) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Investments -->
    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0">Recent Investments</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Equity</th>
                            <th>Quantity</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports['investments'] as $investment)
                        <tr>
                            <td>{{ $investment->customer->name ?? 'N/A' }}</td>
                            <td>{{ $investment->equity->symbol ?? 'N/A' }}</td>
                            <td>{{ number_format($investment->face_value) }}</td>
                            <td>${{ number_format($investment->market_value, 2) }}</td>
                            <td>{{ $investment->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">No investments found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $reports['investments']->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection