@extends('layouts.app')

@section('title', 'Investment Details')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <h2><i class="bi bi-info-circle"></i> Investment Details</h2>
        </div>
        <div class="col text-end">
            <a href="{{ route('investments.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
            <a href="{{ route('investments.edit', $investment->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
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
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Investment Information</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Customer:</th>
                            <td>
                                <a href="{{ route('customers.show', $investment->customer_id) }}">
                                    <strong>{{ $investment->customer->name ?? 'N/A' }}</strong>
                                </a>
                                <br>
                                <small>{{ $investment->customer->email ?? '' }}</small>
                            </td>
                        </tr>
                        <tr>
                            <th>Equity:</th>
                            <td>
                                <a href="{{ route('equities.show', $investment->equity_id) }}">
                                    <strong>{{ $investment->equity->symbol ?? 'N/A' }}</strong>
                                </a>
                                <br>
                                <small>{{ $investment->equity->name ?? '' }}</small>
                                <br>
                                <small>Sector: {{ $investment->equity->sector ?? 'N/A' }}</small>
                            </td>
                        </tr>
                        <tr>
                            <th>Quantity (Shares):</th>
                            <td>{{ number_format($investment->quantity) }}</td>
                        </tr>
                        <tr>
                            <th>Purchase Price:</th>
                            <td>${{ number_format($investment->purchase_price, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Purchase Date:</th>
                            <td>
                                @if($investment->purchase_date)
                                    {{ $investment->purchase_date->format('F d, Y') }}
                                @else
                                    <span class="text-muted">Not specified</span>
                                @endif
                            </td>
                        </tr>
                        @if($investment->notes)
                        <tr>
                            <th>Notes:</th>
                            <td>{{ $investment->notes }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th>Created:</th>
                            <td>
                                @if($investment->created_at)
                                    {{ $investment->created_at->format('F d, Y H:i') }}
                                @else
                                    <span class="text-muted">Unknown</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Last Updated:</th>
                            <td>
                                @if($investment->updated_at)
                                    {{ $investment->updated_at->format('F d, Y H:i') }}
                                @else
                                    <span class="text-muted">Unknown</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Value Summary</h5>
                </div>
                <div class="card-body">
                    @php
                        $holdingValue = $investment->quantity * $investment->purchase_price;
                        $marketValue = $investment->equity 
                            ? $investment->quantity * $investment->equity->current_market_price 
                            : $holdingValue;
                        $gainLoss = $marketValue - $holdingValue;
                        $gainLossPercent = $holdingValue > 0 ? round(($gainLoss / $holdingValue) * 100, 2) : 0;
                        $currentPrice = $investment->equity->current_market_price ?? $investment->purchase_price;
                    @endphp
                    
                    <table class="table table-borderless">
                        <tr>
                            <th width="50%">Current Market Price:</th>
                            <td class="text-end fw-bold">${{ number_format($currentPrice, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Total Investment (Holding):</th>
                            <td class="text-end fw-bold">${{ number_format($holdingValue, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Current Market Value:</th>
                            <td class="text-end fw-bold">${{ number_format($marketValue, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Gain/Loss:</th>
                            <td class="text-end fw-bold {{ $gainLoss >= 0 ? 'text-success' : 'text-danger' }}">
                                ${{ number_format($gainLoss, 2) }}
                            </td>
                        </tr>
                        <tr>
                            <th>Performance:</th>
                            <td class="text-end fw-bold {{ $gainLoss >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ $gainLossPercent }}%
                            </td>
                        </tr>
                    </table>

                    <div class="progress mt-3" style="height: 25px;">
                        @php
                            $progressPercent = $gainLoss >= 0 
                                ? min($gainLossPercent, 100) 
                                : max($gainLossPercent, -100);
                            $progressClass = $gainLoss >= 0 ? 'bg-success' : 'bg-danger';
                        @endphp
                        <div class="progress-bar {{ $progressClass }}" 
                             style="width: {{ abs($progressPercent) }}%">
                            {{ $gainLossPercent }}%
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('investments.create', ['customer_id' => $investment->customer_id]) }}" 
                           class="btn btn-outline-primary">
                            <i class="bi bi-plus-circle"></i> Add Another Investment for this Customer
                        </a>
                        <a href="{{ route('customers.show', $investment->customer_id) }}" 
                           class="btn btn-outline-info">
                            <i class="bi bi-person"></i> View Customer Profile
                        </a>
                        <a href="{{ route('equities.show', $investment->equity_id) }}" 
                           class="btn btn-outline-success">
                            <i class="bi bi-graph-up"></i> View Equity Details
                        </a>
                        <form action="{{ route('investments.destroy', $investment->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100" 
                                    onclick="return confirm('Are you sure you want to delete this investment?')">
                                <i class="bi bi-trash"></i> Delete Investment
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .text-success {
        color: #28a745 !important;
        font-weight: 600;
    }
    .text-danger {
        color: #dc3545 !important;
        font-weight: 600;
    }
    .table-borderless th {
        font-weight: 600;
        color: #495057;
    }
</style>
@endpush