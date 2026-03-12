@extends('layouts.app')

@section('title', 'Equities')

@push('styles')
<style>
    .table td {
        vertical-align: middle;
    }
    .symbol-badge {
        background-color: #e9ecef;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-family: monospace;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2><i class="bi bi-graph-up"></i> Equities</h2>
    </div>
    <div class="col text-end">
        <a href="{{ route('equities.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Equity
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

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Symbol</th>
                        <th>Company Name</th>
                        <th>Sector</th>
                        <th class="text-end">Market Price</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($equities as $equity)
                    <tr>
                        <td>
                            <span class="symbol-badge">{{ $equity['symbol'] }}</span>
                        </td>
                        <td>
                            <strong>{{ $equity['company_name'] }}</strong>
                            @if(!empty($equity['isin']))
                                <br>
                                <small class="text-muted">ISIN: {{ $equity['isin'] }}</small>
                            @endif
                        </td>
                        <td>
                            @if(!empty($equity['sector']))
                                <span class="badge bg-info">{{ $equity['sector'] }}</span>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <span class="fw-bold">${{ number_format($equity['current_market_price'], 2) }}</span>
                            @if(isset($equity['price_change']))
                                <br>
                                <small class="{{ $equity['price_change'] >= 0 ? 'positive' : 'negative' }}">
                                    {{ $equity['price_change'] >= 0 ? '+' : '' }}{{ number_format($equity['price_change'], 2) }}%
                                </small>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('equities.show', $equity['id']) }}" 
                               class="btn btn-sm btn-info" title="View Details">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('equities.edit', $equity['id']) }}" 
                               class="btn btn-sm btn-warning" title="Edit Equity">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('equities.destroy', $equity['id']) }}" 
                                  method="POST" class="d-inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-danger delete-btn" 
                                        data-id="{{ $equity['id'] }}"
                                        data-symbol="{{ $equity['symbol'] }}"
                                        data-company="{{ $equity['company_name'] }}"
                                        title="Delete Equity">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-graph-up fs-1 d-block mb-3 text-muted"></i>
                            <p class="text-muted mb-3">No equities found.</p>
                            <a href="{{ route('equities.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Add Your First Equity
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if(method_exists($equities, 'links'))
        <div class="mt-4">
            {{ $equities->links() }}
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
            const symbol = this.dataset.symbol;
            const company = this.dataset.company;
            
            // Check if this equity has any associated investments or orders
            const hasAssociations = {{ isset($equity['investments_count']) ? $equity['investments_count'] : 0 }} > 0 
                                || {{ isset($equity['orders_count']) ? $equity['orders_count'] : 0 }} > 0;
            
            let warningMessage = '';
            if (hasAssociations) {
                warningMessage = '<br><span class="text-warning"><i class="bi bi-exclamation-triangle"></i> This equity has associated investments or orders. Deleting it may affect related records.</span>';
            }
            
            Swal.fire({
                title: 'Delete Equity?',
                html: `Are you sure you want to delete <strong>${symbol} - ${company}</strong>?<br><br>
                       <span class="text-danger"><i class="bi bi-exclamation-triangle"></i> This action cannot be undone!</span>
                       ${warningMessage}`,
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
                        // Small delay to show loading state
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

    // Show warning if trying to delete with associations
    @if(session('warning'))
        Swal.fire({
            icon: 'warning',
            title: 'Warning!',
            text: '{{ session('warning') }}',
            confirmButtonColor: '#3085d6'
        });
    @endif
});

// Optional: Function to handle bulk price updates
function confirmPriceUpdate() {
    Swal.fire({
        title: 'Update Market Prices?',
        text: 'This will update market prices for all equities from the external API. This may take a few moments.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, update prices',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Updating...',
                html: 'Please wait while we update market prices.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Submit the update form
            document.getElementById('priceUpdateForm').submit();
        }
    });
}
</script>
@endpush