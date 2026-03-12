@extends('layouts.app')

@section('title', 'Sub-Broker Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2><i class="bi bi-people-fill"></i> Sub-Broker Dashboard</h2>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6>Total Customers</h6>
                <h3>{{ $totalCustomers }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6>Today's Turnover</h6>
                <h3>${{ number_format($todayTurnover, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6>Commission Earned</h6>
                <h3>${{ number_format($commissionEarned, 2) }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Customer List -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">My Customers</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>KYC Status</th>
                                <th>Total Investment</th>
                                <th>Today's Trades</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customers as $customer)
                            <tr>
                                <td>{{ $customer['name'] }}</td>
                                <td>
                                    <span class="badge bg-{{ $customer['kyc_status'] === 'approved' ? 'success' : 'warning' }}">
                                        {{ ucfirst($customer['kyc_status']) }}
                                    </span>
                                </td>
                                <td>${{ number_format($customer['total_investment'] ?? 0, 2) }}</td>
                                <td>{{ $customer['today_trades'] ?? 0 }}</td>
                                <td>
                                    <a href="{{ route('customers.show', $customer['id']) }}" 
                                       class="btn btn-sm btn-info">View</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending KYC -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Pending KYC Approvals</h5>
            </div>
            <div class="card-body">
                @forelse($pendingKyc as $kyc)
                <div class="border-bottom pb-2 mb-2">
                    <p class="mb-1"><strong>{{ $kyc['name'] }}</strong></p>
                    <small class="text-muted">{{ $kyc['email'] }}</small>
                    <div class="mt-2">
                        <a href="#" class="btn btn-sm btn-success">Approve</a>
                        <a href="#" class="btn btn-sm btn-danger">Reject</a>
                    </div>
                </div>
                @empty
                <p class="text-muted">No pending KYC requests</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection