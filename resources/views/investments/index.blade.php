@extends('layouts.app')

@section('title', 'Investments')

@push('styles')
<style>
    .positive { 
        color: #28a745; 
        font-weight: 500;
    }
    .negative { 
        color: #dc3545; 
        font-weight: 500;
    }
    .filter-card {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
    }
    .table td {
        vertical-align: middle;
    }
</style>
@endpush

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2><i class="bi bi-cash-stack"></i> Investments</h2>
    </div>
    <div class="col text-end">
        <a href="{{ route('investments.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Investment
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-none" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-none" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Filters -->
<div class="card mb-4 filter-card">
    <div class="card-body">
        <form method="GET" action="{{ route('investments.index') }}" class="row g-3" id="filterForm">
            <div class="col-md-3">
                <label for="customer_id" class="form-label">Customer</label>
                <select name="customer_id" id="customer_id" class="form-select">
                    <option value="">All Customers</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer['id'] }}" {{ request('customer_id') == $customer['id'] ? 'selected' : '' }}>
                            {{ $customer['name'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="equity_id" class="form-label">Equity</label>
                <select name="equity_id" id="equity_id" class="form-select">
                    <option value="">All Equities</option>
                    @foreach($equities as $equity)
                        <option value="{{ $equity['id'] }}" {{ request('equity_id') == $equity['id'] ? 'selected' : '' }}>
                            {{ $equity['symbol'] }} - {{ $equity['company_name'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="gain_loss_type" class="form-label">Gain/Loss Type</label>
                <select name="gain_loss_type" id="gain_loss_type" class="form-select">
                    <option value="">All</option>
                    <option value="positive" {{ request('gain_loss_type') == 'positive' ? 'selected' : '' }}>Positive (Profit)</option>
                    <option value="negative" {{ request('gain_loss_type') == 'negative' ? 'selected' : '' }}>Negative (Loss)</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="per_page" class="form-label">Per Page</label>
                <select name="per_page" id="per_page" class="form-select">
                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter"></i> Apply Filters
                </button>
                <a href="{{ route('investments.index') }}" class="btn btn-secondary">
                    <i class="bi bi-eraser"></i> Clear Filters
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Investments Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Equity</th>
                        <th class="text-end">Face Value</th>
                        <th class="text-end">Avg Price</th>
                        <th class="text-end">Market Price</th>
                        <th class="text-end">Holding</th>
                        <th class="text-end">Market Value</th>
                        <th class="text-end">Gain/Loss</th>
                        <th class="text-end">Purchase Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($investments as $investment)
                    <tr>
                        <td>
                            <strong>{{ $investment['customer']['name'] }}</strong><br>
                            <small class="text-muted">{{ $investment['customer']['email'] }}</small>
                        </td>
                        <td>
                            <strong>{{ $investment['equity']['symbol'] }}</strong><br>
                            <small class="text-muted">{{ $investment['equity']['company_name'] }}</small>
                        </td>
                        <td class="text-end">{{ number_format($investment['face_value']) }}</td>
                        <td class="text-end">${{ number_format($investment['average_price'], 2) }}</td>
                        <td class="text-end">${{ number_format($investment['market_price'], 2) }}</td>
                        <td class="text-end">${{ number_format($investment['holding_value'], 2) }}</td>
                        <td class="text-end">${{ number_format($investment['market_value'], 2) }}</td>
                        <td class="text-end {{ $investment['gain_loss'] >= 0 ? 'positive' : 'negative' }}">
                            ${{ number_format($investment['gain_loss'], 2) }}
                            <br>
                            <small>{{ $investment['gain_loss_percentage'] ?? '' }}</small>
                        </td>
                        <td class="text-end">{{ \Carbon\Carbon::parse($investment['purchase_date'])->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('investments.show', $investment['id']) }}" 
                               class="btn btn-sm btn-info" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('investments.edit', $investment['id']) }}" 
                               class="btn btn-sm btn-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('investments.destroy', $investment['id']) }}" 
                                  method="POST" class="d-inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-danger delete-btn" 
                                        data-id="{{ $investment['id'] }}"
                                        data-investment="{{ $investment['equity']['symbol'] }} - {{ $investment['customer']['name'] }}"
                                        title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-4">
                            <i class="bi bi-inbox fs-1 d-block mb-3 text-muted"></i>
                            <p class="text-muted">No investments found.</p>
                            <a href="{{ route('investments.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle"></i> Add Your First Investment
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if(method_exists($investments, 'links'))
        <div class="mt-4">
            {{ $investments->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<!-- Include SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle delete button clicks
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const form = this.closest('form.delete-form');
            const investmentInfo = this.dataset.investment;
            
            Swal.fire({
                title: 'Delete Investment?',
                html: `Are you sure you want to delete the investment for <strong>${investmentInfo}</strong>?<br><br>
                       <span class="text-danger"><i class="bi bi-exclamation-triangle"></i> This action cannot be undone!</span>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return new Promise((resolve) => {
                        setTimeout(() => {
                            form.submit();
                            resolve();
                        }, 300);
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            });
        });
    });

    // Show success message if exists
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    @endif

    // Show error message if exists
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session('error') }}',
            timer: 3000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    @endif

    // Auto-submit form when per_page changes (optional)
    document.getElementById('per_page').addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });

    // Show warning if no results after filtering
    @if(request()->anyFilled(['customer_id', 'equity_id', 'gain_loss_type']) && $investments->isEmpty())
        Swal.fire({
            icon: 'info',
            title: 'No Results Found',
            text: 'No investments match your filter criteria. Try adjusting your filters.',
            confirmButtonColor: '#3085d6'
        });
    @endif
});

// Optional: Function to handle bulk actions if needed
function confirmBulkAction(action) {
    Swal.fire({
        title: 'Confirm Action',
        text: `Are you sure you want to ${action} the selected investments?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, proceed'
    }).then((result) => {
        if (result.isConfirmed) {
            // Submit bulk action form
            document.getElementById('bulkActionForm').submit();
        }
    });
}
</script>
@endpush