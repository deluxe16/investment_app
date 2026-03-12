@extends('layouts.app')

@section('title', 'My Reports')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2><i class="bi bi-graph-up"></i> My Investment Reports</h2>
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
                    <h6>Total Investments</h6>
                    <h3>{{ $reports['investment_stats']->total ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6>Total Orders</h6>
                    <h3>{{ $reports['order_stats']->total ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6>Portfolio Value</h6>
                    <h3>${{ number_format($reports['investment_stats']->total_market ?? 0, 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6>Total P&L</h6>
                    <h3 class="{{ ($reports['investment_stats']->total_gain_loss ?? 0) >= 0 ? 'text-white' : 'text-danger' }}">
                        ${{ number_format($reports['investment_stats']->total_gain_loss ?? 0, 2) }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Statistics -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Order Statistics</h5>
                </div>
                <div class="card-body">
                    <canvas id="orderChart" style="height: 300px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <tr>
                            <td>Total Orders:</td>
                            <td><strong>{{ $reports['order_stats']->total ?? 0 }}</strong></td>
                        </tr>
                        <tr>
                            <td>Completed Orders:</td>
                            <td><strong class="text-success">{{ $reports['order_stats']->completed ?? 0 }}</strong></td>
                        </tr>
                        <tr>
                            <td>Pending Orders:</td>
                            <td><strong class="text-warning">{{ $reports['order_stats']->pending ?? 0 }}</strong></td>
                        </tr>
                        <tr>
                            <td>Cancelled Orders:</td>
                            <td><strong class="text-danger">{{ $reports['order_stats']->cancelled ?? 0 }}</strong></td>
                        </tr>
                        <tr>
                            <td>Partially Filled:</td>
                            <td><strong class="text-info">{{ $reports['order_stats']->partially_filled ?? 0 }}</strong></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Investments List -->
    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0">My Investments</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Symbol</th>
                            <th>Face Value</th>
                            <th>Avg Price</th>
                            <th>Market Price</th>
                            <th>Holding Value</th>
                            <th>Market Value</th>
                            <th>Gain/Loss</th>
                            <th>Purchase Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports['investments'] as $investment)
                        <tr>
                            <td>{{ $investment->equity->symbol ?? 'N/A' }}</td>
                            <td>{{ number_format($investment->face_value) }}</td>
                            <td>${{ number_format($investment->average_price, 2) }}</td>
                            <td>${{ number_format($investment->market_price, 2) }}</td>
                            <td>${{ number_format($investment->holding_value, 2) }}</td>
                            <td>${{ number_format($investment->market_value, 2) }}</td>
                            <td class="{{ $investment->gain_loss >= 0 ? 'text-success' : 'text-danger' }}">
                                ${{ number_format($investment->gain_loss, 2) }}
                            </td>
                            <td>{{ $investment->purchase_date ? date('d M Y', strtotime($investment->purchase_date)) : 'N/A' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">No investments found</td>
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

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('orderChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'Pending', 'Cancelled', 'Partially Filled'],
            datasets: [{
                data: [
                    {{ $reports['order_stats']->completed ?? 0 }},
                    {{ $reports['order_stats']->pending ?? 0 }},
                    {{ $reports['order_stats']->cancelled ?? 0 }},
                    {{ $reports['order_stats']->partially_filled ?? 0 }}
                ],
                backgroundColor: ['#28a745', '#ffc107', '#dc3545', '#17a2b8']
            }]
        }
    });
});
</script>
@endpush
@endsection