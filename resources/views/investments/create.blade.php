@extends('layouts.app')

@section('title', 'Create Investment')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2><i class="bi bi-plus-circle"></i> Create New Investment</h2>
    </div>
    <div class="col text-end">
        <a href="{{ route('investments.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('investments.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="customer_id" class="form-label">Customer <span class="text-danger">*</span></label>
                            <select class="form-select @error('customer_id') is-invalid @enderror" 
                                    id="customer_id" name="customer_id" required>
                                <option value="">Select Customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" 
                                        {{ old('customer_id', $selectedCustomerId ?? '') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }} ({{ $customer->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="equity_id" class="form-label">Equity <span class="text-danger">*</span></label>
                            <select class="form-select @error('equity_id') is-invalid @enderror" 
                                    id="equity_id" name="equity_id" required>
                                <option value="">Select Equity</option>
                                @foreach($equities as $equity)
                                    <option value="{{ $equity->id }}" 
                                            data-price="{{ $equity->current_market_price }}"
                                            {{ old('equity_id') == $equity->id ? 'selected' : '' }}>
                                        {{ $equity->symbol }} - {{ $equity->company_name }} 
                                        (${{ number_format($equity->current_market_price, 2) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('equity_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <!-- FIXED: Changed name from 'face_value' to 'quantity' -->
                            <label for="quantity" class="form-label">Face Value (Shares) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.01" 
                                   class="form-control @error('quantity') is-invalid @enderror" 
                                   id="quantity" name="quantity" 
                                   value="{{ old('quantity') }}" 
                                   placeholder="Enter number of shares"
                                   required>
                            <small class="text-muted">Number of shares purchased</small>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <!-- FIXED: Changed name from 'average_price' to 'purchase_price' -->
                            <label for="purchase_price" class="form-label">Average Price ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.01" 
                                   class="form-control @error('purchase_price') is-invalid @enderror" 
                                   id="purchase_price" name="purchase_price" 
                                   value="{{ old('purchase_price') }}" 
                                   placeholder="Enter purchase price per share"
                                   required>
                            <small class="text-muted">Price paid per share</small>
                            @error('purchase_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="purchase_date" class="form-label">Purchase Date <span class="text-danger">*</span></label>
                        <input type="date" 
                               class="form-control @error('purchase_date') is-invalid @enderror" 
                               id="purchase_date" name="purchase_date" 
                               value="{{ old('purchase_date', date('Y-m-d')) }}" 
                               required>
                        @error('purchase_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="text-end">
                        <button type="reset" class="btn btn-secondary">Reset</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Create Investment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Investment Summary</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <th>Equity:</th>
                        <td id="previewEquity">Not selected</td>
                    </tr>
                    <tr>
                        <th>Market Price:</th>
                        <td id="previewMarketPrice">-</td>
                    </tr>
                    <tr>
                        <th>Face Value:</th>
                        <td id="previewQuantity">0</td>
                    </tr>
                    <tr>
                        <th>Avg Price:</th>
                        <td id="previewPrice">-</td>
                    </tr>
                    <tr>
                        <th>Holding Value:</th>
                        <td id="previewHolding">$0.00</td>
                    </tr>
                    <tr>
                        <th>Market Value:</th>
                        <td id="previewMarketValue">$0.00</td>
                    </tr>
                    <tr>
                        <th>Gain/Loss:</th>
                        <td id="previewGainLoss">$0.00</td>
                    </tr>
                    <tr>
                        <th>Purchase Date:</th>
                        <td id="previewPurchaseDate">{{ date('m/d/Y') }}</td>
                    </tr>
                </table>

                <div id="previewProgress" class="progress mt-3" style="height: 20px; display: none;">
                    <div id="previewProgressBar" class="progress-bar" style="width: 0%"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const equitySelect = document.getElementById('equity_id');
    const quantityInput = document.getElementById('quantity'); // FIXED
    const priceInput = document.getElementById('purchase_price'); // FIXED
    const purchaseDateInput = document.getElementById('purchase_date');
    
    // Preview elements
    const previewEquity = document.getElementById('previewEquity');
    const previewMarketPrice = document.getElementById('previewMarketPrice');
    const previewQuantity = document.getElementById('previewQuantity'); // FIXED
    const previewPrice = document.getElementById('previewPrice'); // FIXED
    const previewHolding = document.getElementById('previewHolding');
    const previewMarketValue = document.getElementById('previewMarketValue');
    const previewGainLoss = document.getElementById('previewGainLoss');
    const previewPurchaseDate = document.getElementById('previewPurchaseDate');
    const previewProgress = document.getElementById('previewProgress');
    const previewProgressBar = document.getElementById('previewProgressBar');

    // Update when equity changes
    equitySelect.addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        if (selected && selected.value) {
            const price = selected.dataset.price;
            previewEquity.textContent = selected.text.split('(')[0].trim();
            previewMarketPrice.textContent = '$' + parseFloat(price).toFixed(2);
        } else {
            previewEquity.textContent = 'Not selected';
            previewMarketPrice.textContent = '-';
        }
        calculateTotals();
    });

    // Update purchase date preview
    purchaseDateInput.addEventListener('change', function() {
        if (this.value) {
            const date = new Date(this.value);
            const formattedDate = date.toLocaleDateString('en-US', {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit'
            }).replace(/\//g, '/');
            previewPurchaseDate.textContent = formattedDate;
        } else {
            previewPurchaseDate.textContent = 'Not selected';
        }
    });

    function calculateTotals() {
        const quantity = parseFloat(quantityInput.value) || 0;
        const purchasePrice = parseFloat(priceInput.value) || 0;
        const marketPrice = equitySelect.selectedIndex > 0 
            ? parseFloat(equitySelect.options[equitySelect.selectedIndex].dataset.price) || 0 
            : 0;
        
        // Update previews
        previewQuantity.textContent = quantity;
        previewPrice.textContent = purchasePrice ? '$' + purchasePrice.toFixed(2) : '-';
        
        // Calculate values
        const holdingValue = quantity * purchasePrice;
        const marketValue = quantity * marketPrice;
        const gainLoss = marketValue - holdingValue;
        const gainLossPercent = holdingValue > 0 ? ((gainLoss / holdingValue) * 100).toFixed(2) : 0;
        
        // Update value previews
        previewHolding.textContent = '$' + holdingValue.toFixed(2);
        previewMarketValue.textContent = '$' + marketValue.toFixed(2);
        previewGainLoss.textContent = '$' + gainLoss.toFixed(2);
        previewGainLoss.className = gainLoss >= 0 ? 'positive' : 'negative';
        
        // Show progress bar
        if (quantity > 0 && marketPrice > 0) {
            previewProgress.style.display = 'block';
            const progressPercent = Math.min(Math.abs(gainLossPercent), 100);
            previewProgressBar.style.width = progressPercent + '%';
            previewProgressBar.className = 'progress-bar ' + (gainLoss >= 0 ? 'bg-success' : 'bg-danger');
            previewProgressBar.textContent = gainLossPercent + '%';
        } else {
            previewProgress.style.display = 'none';
        }
    }

    // Add input listeners
    quantityInput.addEventListener('input', calculateTotals);
    priceInput.addEventListener('input', calculateTotals);
    
    // Initial calculation if there are old values
    calculateTotals();
    
    // Trigger initial purchase date preview
    if (purchaseDateInput.value) {
        const event = new Event('change');
        purchaseDateInput.dispatchEvent(event);
    }
});
</script>

<style>
.positive {
    color: #28a745;
    font-weight: 600;
}
.negative {
    color: #dc3545;
    font-weight: 600;
}
.table-borderless th {
    font-weight: 600;
    color: #495057;
}
.table-borderless td {
    text-align: right;
}
</style>
@endpush