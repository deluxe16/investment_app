@extends('layouts.app')

@section('title', 'Customer Details')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2><i class="bi bi-person"></i> Customer Details</h2>
    </div>
    <div class="col text-end">
        <a href="{{ route('customers.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
        <a href="{{ route('investments.create', ['customer_id' => $customer->id]) }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Investment
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Customer Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <th width="40%">Name:</th>
                        <td>{{ $customer->name }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $customer->email }}</td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td>{{ $customer->phone ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td>{{ $customer->address ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Created:</th>
                        <td>{{ $customer->created_at->format('M d, Y') }}</td>
                    </tr>
                </table>

                <div class="d-grid gap-2">
                    <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit Customer
                    </a>
                    <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this customer?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-trash"></i> Delete Customer
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Portfolio Summary</h5>
            </div>
            <div class="card-body">
                @php
                    // Calculate totals using collection methods instead of array_column
                    $totalHolding = $investments->sum(function($investment) {
                        return $investment->quantity * $investment->purchase_price;
                    });
                    
                    $totalMarket = $investments->sum(function($investment) {
                        if ($investment->equity) {
                            return $investment->quantity * $investment->equity->current_market_price;
                        }
                        return $investment->quantity * $investment->purchase_price;
                    });
                    
                    $totalGainLoss = $totalMarket - $totalHolding;
                    $performancePercentage = $totalHolding > 0 
                        ? round(($totalGainLoss / $totalHolding) * 100, 2) 
                        : 0;
                @endphp
                
                <table class="table table-sm table-borderless">
                    <tr>
                        <th width="60%">Total Investments:</th>
                        <td class="fw-bold">{{ $investments->count() }}</td>
                    </tr>
                    <tr>
                        <th>Total Holding:</th>
                        <td class="fw-bold">${{ number_format($totalHolding, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Market Value:</th>
                        <td class="fw-bold">${{ number_format($totalMarket, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Total Gain/Loss:</th>
                        <td class="fw-bold {{ $totalGainLoss >= 0 ? 'positive' : 'negative' }}">
                            ${{ number_format($totalGainLoss, 2) }}
                        </td>
                    </tr>
                    <tr>
                        <th>Performance:</th>
                        <td class="fw-bold {{ $totalGainLoss >= 0 ? 'positive' : 'negative' }}">
                            {{ $performancePercentage }}%
                        </td>
                    </tr>
                </table>

                <!-- Performance Progress Bar -->
                @if($investments->count() > 0)
                <div class="mt-3">
                    <div class="progress" style="height: 10px;">
                        @php
                            $progressPercent = $totalGainLoss >= 0 
                                ? min($performancePercentage, 100) 
                                : max($performancePercentage, -100);
                            $progressClass = $totalGainLoss >= 0 ? 'bg-success' : 'bg-danger';
                        @endphp
                        <div class="progress-bar {{ $progressClass }}" 
                             style="width: {{ abs($progressPercent) }}%">
                        </div>
                    </div>
                    <small class="text-muted">{{ abs($performancePercentage) }}% {{ $totalGainLoss >= 0 ? 'gain' : 'loss' }}</small>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Investment Portfolio</h5>
                <a href="{{ route('investments.create', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-circle"></i> Add Investment
                </a>
            </div>
            <div class="card-body">
                @if($investments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Equity</th>
                                    <th class="text-end">Quantity</th>
                                    <th class="text-end">Avg Price</th>
                                    <th class="text-end">Market Price</th>
                                    <th class="text-end">Holding</th>
                                    <th class="text-end">Market Value</th>
                                    <th class="text-end">Gain/Loss</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($investments as $investment)
                                @php
                                    $holdingValue = $investment->quantity * $investment->purchase_price;
                                    $marketValue = $investment->equity 
                                        ? $investment->quantity * $investment->equity->current_market_price 
                                        : $holdingValue;
                                    $gainLoss = $marketValue - $holdingValue;
                                    $gainLossPercent = $holdingValue > 0 
                                        ? round(($gainLoss / $holdingValue) * 100, 2) 
                                        : 0;
                                @endphp
                                <tr>
                                    <td>
                                        <strong>{{ $investment->equity->symbol ?? 'N/A' }}</strong><br>
                                        <small>{{ $investment->equity->name ?? 'Unknown' }}</small>
                                    </td>
                                    <td class="text-end">{{ number_format($investment->quantity) }}</td>
                                    <td class="text-end">${{ number_format($investment->purchase_price, 2) }}</td>
                                    <td class="text-end">
                                        ${{ number_format($investment->equity->current_market_price ?? 0, 2) }}
                                    </td>
                                    <td class="text-end">${{ number_format($holdingValue, 2) }}</td>
                                    <td class="text-end">${{ number_format($marketValue, 2) }}</td>
                                    <td class="text-end {{ $gainLoss >= 0 ? 'positive' : 'negative' }}">
                                        ${{ number_format($gainLoss, 2) }}
                                        <br><small>({{ $gainLossPercent }}%)</small>
                                    </td>
                                    <td>
                                        <a href="{{ route('investments.show', $investment->id) }}" 
                                           class="btn btn-sm btn-info" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('investments.edit', $investment->id) }}" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="4" class="text-end">Totals:</th>
                                    <th class="text-end">${{ number_format($totalHolding, 2) }}</th>
                                    <th class="text-end">${{ number_format($totalMarket, 2) }}</th>
                                    <th class="text-end {{ $totalGainLoss >= 0 ? 'positive' : 'negative' }}">
                                        ${{ number_format($totalGainLoss, 2) }}
                                    </th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <!-- Sector Distribution -->
                    @php
                        $sectorDistribution = $investments->groupBy(function($investment) {
                            return $investment->equity->sector ?? 'Uncategorized';
                        })->map(function($group) {
                            return $group->sum(function($investment) {
                                return $investment->quantity * $investment->purchase_price;
                            });
                        });
                    @endphp
                    
                    @if($sectorDistribution->count() > 1)
                        <div class="mt-4">
                            <h6>Sector Distribution</h6>
                            <div class="row">
                                @foreach($sectorDistribution as $sector => $value)
                                    @php
                                        $percentage = $totalHolding > 0 
                                            ? round(($value / $totalHolding) * 100, 1) 
                                            : 0;
                                    @endphp
                                    <div class="col-md-6 mb-2">
                                        <div class="d-flex justify-content-between small">
                                            <span>{{ $sector }}</span>
                                            <span>${{ number_format($value, 2) }} ({{ $percentage }}%)</span>
                                        </div>
                                        <div class="progress" style="height: 5px;">
                                            <div class="progress-bar bg-info" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-pie-chart fs-1 text-muted"></i>
                        <p class="mt-2 text-muted">No investments found for this customer.</p>
                        <a href="{{ route('investments.create', ['customer_id' => $customer->id]) }}" 
                           class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Add First Investment
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .positive {
        color: #28a745;
        font-weight: 600;
    }
    .negative {
        color: #dc3545;
        font-weight: 600;
    }
    .table th {
        font-weight: 600;
        color: #495057;
    }
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,.125);
    }
</style>
@endpush