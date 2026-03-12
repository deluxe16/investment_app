@extends('layouts.app')

@section('title', 'Orders')

@push('styles')
<style>
    .positive { color: #28a745; }
    .negative { color: #dc3545; }
</style>
@endpush

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2><i class="bi bi-list-check"></i> Orders</h2>
    </div>
    <div class="col text-end">
        <a href="{{ route('orders.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Place New Order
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

<!-- Order Tabs -->
<ul class="nav nav-tabs mb-4" id="orderTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="open-tab" data-bs-toggle="tab" data-bs-target="#open" 
                type="button" role="tab">Open Orders</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="executed-tab" data-bs-toggle="tab" data-bs-target="#executed" 
                type="button" role="tab">Executed Orders</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="cancelled-tab" data-bs-toggle="tab" data-bs-target="#cancelled" 
                type="button" role="tab">Cancelled/Rejected</button>
    </li>
</ul>

<div class="tab-content" id="orderTabsContent">
    <!-- Open Orders -->
    <div class="tab-pane fade show active" id="open" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Symbol</th>
                                <th>Type</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Filled</th>
                                <th>Pending</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($openOrders ?? [] as $order)
                            <tr>
                                <td>{{ $order['order_number'] }}</td>
                                <td>{{ $order['equity']['symbol'] }}</td>
                                <td>
                                    <span class="badge bg-{{ $order['order_type'] === 'BUY' ? 'success' : 'danger' }}">
                                        {{ $order['order_type'] }}
                                    </span>
                                </td>
                                <td>{{ $order['quantity'] }}</td>
                                <td>${{ number_format($order['price'] ?? $order['average_fill_price'] ?? 0, 2) }}</td>
                                <td>
                                    @switch($order['status'])
                                        @case('PENDING')
                                            <span class="badge bg-warning">Pending</span>
                                            @break
                                        @case('SENT_TO_EXCHANGE')
                                            <span class="badge bg-info">Sent to Exchange</span>
                                            @break
                                        @case('PARTIALLY_FILLED')
                                            <span class="badge bg-primary">Partially Filled</span>
                                            @break
                                    @endswitch
                                </td>
                                <td>{{ $order['filled_quantity'] ?? 0 }}</td>
                                <td>{{ $order['pending_quantity'] ?? 0 }}</td>
                                <td>
                                    @if(in_array($order['status'], ['PENDING', 'SENT_TO_EXCHANGE', 'PARTIALLY_FILLED']))
                                        <button class="btn btn-sm btn-danger cancel-order-btn" 
                                                data-order-id="{{ $order['id'] }}"
                                                data-order-number="{{ $order['order_number'] }}">
                                            <i class="bi bi-x-circle"></i> Cancel
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center">No open orders found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Executed Orders -->
    <div class="tab-pane fade" id="executed" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Symbol</th>
                                <th>Type</th>
                                <th>Qty</th>
                                <th>Avg Price</th>
                                <th>Total Value</th>
                                <th>Filled At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($executedOrders ?? [] as $order)
                            <tr>
                                <td>{{ $order['order_number'] }}</td>
                                <td>{{ $order['equity']['symbol'] }}</td>
                                <td>
                                    <span class="badge bg-{{ $order['order_type'] === 'BUY' ? 'success' : 'danger' }}">
                                        {{ $order['order_type'] }}
                                    </span>
                                </td>
                                <td>{{ $order['quantity'] }}</td>
                                <td>${{ number_format($order['average_fill_price'] ?? 0, 2) }}</td>
                                <td>${{ number_format($order['total_value'] ?? 0, 2) }}</td>
                                <td>{{ isset($order['filled_at']) ? date('d M Y H:i', strtotime($order['filled_at'])) : 'N/A' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">No executed orders found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Cancelled/Rejected -->
    <div class="tab-pane fade" id="cancelled" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Symbol</th>
                                <th>Type</th>
                                <th>Qty</th>
                                <th>Status</th>
                                <th>Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cancelledOrders ?? [] as $order)
                            <tr>
                                <td>{{ $order['order_number'] }}</td>
                                <td>{{ $order['equity']['symbol'] }}</td>
                                <td>
                                    <span class="badge bg-{{ $order['order_type'] === 'BUY' ? 'success' : 'danger' }}">
                                        {{ $order['order_type'] }}
                                    </span>
                                </td>
                                <td>{{ $order['quantity'] }}</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $order['status'] }}</span>
                                </td>
                                <td>{{ $order['cancellation_reason'] ?? $order['rejection_reason'] ?? 'N/A' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">No cancelled or rejected orders found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Positions Card -->
<div class="card mt-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">Current Positions</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Symbol</th>
                        <th>Net Quantity</th>
                        <th>Net Value</th>
                        <th>Current Market Price</th>
                        <th>Unrealized P&L</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($positions ?? [] as $position)
                    <tr>
                        <td>{{ $position['equity']['symbol'] }}</td>
                        <td>{{ $position['net_quantity'] ?? 0 }}</td>
                        <td>${{ number_format($position['net_value'] ?? 0, 2) }}</td>
                        <td>${{ number_format($position['equity']['current_market_price'] ?? 0, 2) }}</td>
                        <td class="{{ isset($position['unrealized_pl']) && $position['unrealized_pl'] >= 0 ? 'positive' : 'negative' }}">
                            ${{ number_format($position['unrealized_pl'] ?? 0, 2) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">No positions found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Include SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle cancel order button clicks
    document.querySelectorAll('.cancel-order-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const orderId = this.dataset.orderId;
            const orderNumber = this.dataset.orderNumber;
            const cancelButton = this;
            
            Swal.fire({
                title: 'Cancel Order?',
                html: `Are you sure you want to cancel order <strong>#${orderNumber}</strong>?<br><br>
                       <div class="text-start">
                           <label for="cancelReason" class="form-label">Reason for cancellation (optional):</label>
                           <textarea id="cancelReason" class="form-control" rows="2" 
                                     placeholder="Enter reason..."></textarea>
                       </div>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, cancel order',
                cancelButtonText: 'No, keep it',
                reverseButtons: true,
                preConfirm: () => {
                    const reason = document.getElementById('cancelReason').value;
                    return fetch(`/orders/${orderId}/cancel`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ 
                            reason: reason || 'User requested cancellation' 
                        })
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(response.statusText);
                        }
                        return response.json();
                    })
                    .catch(error => {
                        Swal.showValidationMessage(`Request failed: ${error}`);
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    if (result.value && result.value.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Cancelled!',
                            text: 'Order has been cancelled successfully.',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Failed!',
                            text: result.value?.message || 'Failed to cancel order. Please try again.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                }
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
            showConfirmButton: false
        });
    @endif

    // Show error message if exists
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session('error') }}',
            timer: 3000,
            showConfirmButton: false
        });
    @endif
});
</script>
@endpush