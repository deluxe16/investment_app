@extends('layouts.app')

@section('title', 'Admin Reports')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2><i class="bi bi-graph-up"></i> System Reports</h2>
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

    <!-- User Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6>Total Users</h6>
                    <h3>{{ $reports['totalUsers'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6>Brokers</h6>
                    <h3>{{ $reports['totalBrokers'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6>Sub-Brokers</h6>
                    <h3>{{ $reports['totalSubBrokers'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6>Customers</h6>
                    <h3>{{ $reports['totalCustomers'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Investment Statistics -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Investment Overview</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="text-center p-3 border rounded">
                                <h6 class="text-muted">Total Investments</h6>
                                <h3>{{ $reports['investmentStats']->total_investments ?? 0 }}</h3>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3 border rounded">
                                <h6 class="text-muted">Total Value</h6>
                                <h3>${{ number_format($reports['investmentStats']->total_value ?? 0, 2) }}</h3>
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <div class="text-center p-3 border rounded">
                                <h6 class="text-muted">Total P&L</h6>
                                <h3 class="{{ ($reports['investmentStats']->total_gain_loss ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                                    ${{ number_format($reports['investmentStats']->total_gain_loss ?? 0, 2) }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Statistics -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Order Overview</h5>
                </div>
                <div class="card-body">
                    <canvas id="orderChart" style="height: 200px;"></canvas>
                    <div class="mt-3">
                        <table class="table table-sm">
                            <tr>
                                <td>Total Orders:</td>
                                <td><strong>{{ $reports['orderStats']->total ?? 0 }}</strong></td>
                            </tr>
                            <tr>
                                <td>Completed:</td>
                                <td><span class="badge bg-success">{{ $reports['orderStats']->completed ?? 0 }}</span></td>
                            </tr>
                            <tr>
                                <td>Pending:</td>
                                <td><span class="badge bg-warning">{{ $reports['orderStats']->pending ?? 0 }}</span></td>
                            </tr>
                            <tr>
                                <td>Cancelled:</td>
                                <td><span class="badge bg-danger">{{ $reports['orderStats']->cancelled ?? 0 }}</span></td>
                            </tr>
                            <tr>
                                <td>Total Value:</td>
                                <td><strong>${{ number_format($reports['orderStats']->total_value ?? 0, 2) }}</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sector Performance -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Sector Performance</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Sector</th>
                                    <th>Investments</th>
                                    <th>Total Value</th>
                                    <th>P&L</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reports['sectorPerformance'] as $sector)
                                <tr>
                                    <td>{{ $sector->sector }}</td>
                                    <td>{{ $sector->investment_count }}</td>
                                    <td>${{ number_format($sector->total_value, 2) }}</td>
                                    <td class="{{ $sector->total_gain_loss >= 0 ? 'text-success' : 'text-danger' }}">
                                        ${{ number_format($sector->total_gain_loss, 2) }}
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

    <!-- Recent Users -->
    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0">Recent Users</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reports['recentUsers'] as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge bg-info">{{ ucfirst($user->user_type) }}</span></td>
                            <td>
                                @if($user->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @elseif($user->status === 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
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
            labels: ['Completed', 'Pending', 'Cancelled'],
            datasets: [{
                data: [
                    {{ $reports['orderStats']->completed ?? 0 }},
                    {{ $reports['orderStats']->pending ?? 0 }},
                    {{ $reports['orderStats']->cancelled ?? 0 }}
                ],
                backgroundColor: ['#28a745', '#ffc107', '#dc3545']
            }]
        }
    });
});
</script>
@endpush
@endsection