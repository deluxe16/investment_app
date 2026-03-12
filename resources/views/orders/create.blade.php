@extends('layouts.app')

@section('title', 'Place Order')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-cart-plus"></i> Place New Order</h4>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Available Balance: <strong>${{ number_format($balance, 2) }}</strong>
                    </div>

                    <form method="POST" action="{{ route('orders.store') }}" id="orderForm">
                        @csrf

                        <div class="row mb-3">
                            <label for="equity_id" class="col-md-3 col-form-label">Select Equity <span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <select class="form-select @error('equity_id') is-invalid @enderror" 
                                        id="equity_id" name="equity_id" required>
                                    <option value="">Choose an equity</option>
                                    @foreach($equities as $equity)
                                        <option value="{{ $equity->id }}" data-price="{{ $equity->current_market_price }}" 
                                            {{ old('equity_id') == $equity->id ? 'selected' : '' }}>
                                            {{ $equity->symbol }} - {{ $equity->company_name }} (LTP: ${{ $equity->current_market_price }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('equity_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="order_type" class="col-md-3 col-form-label">Order Type <span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="order_type" id="buy" value="BUY" 
                                           {{ old('order_type', 'BUY') == 'BUY' ? 'checked' : '' }} required>
                                    <label class="btn btn-outline-success" for="buy">BUY</label>
                                    
                                    <input type="radio" class="btn-check" name="order_type" id="sell" value="SELL" 
                                           {{ old('order_type') == 'SELL' ? 'checked' : '' }} required>
                                    <label class="btn btn-outline-danger" for="sell">SELL</label>
                                </div>
                                @error('order_type')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="transaction_type" class="col-md-3 col-form-label">Transaction Type <span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <select class="form-select @error('transaction_type') is-invalid @enderror" 
                                        id="transaction_type" name="transaction_type" required>
                                    <option value="REGULAR" {{ old('transaction_type') == 'REGULAR' ? 'selected' : '' }}>Regular (Delivery)</option>
                                    <option value="INTRADAY" {{ old('transaction_type') == 'INTRADAY' ? 'selected' : '' }}>Intraday</option>
                                    <option value="MARGIN" {{ old('transaction_type') == 'MARGIN' ? 'selected' : '' }}>Margin</option>
                                </select>
                                @error('transaction_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="price_type" class="col-md-3 col-form-label">Price Type <span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <select class="form-select @error('price_type') is-invalid @enderror" 
                                        id="price_type" name="price_type" required>
                                    <option value="MARKET" {{ old('price_type') == 'MARKET' ? 'selected' : '' }}>Market</option>
                                    <option value="LIMIT" {{ old('price_type') == 'LIMIT' ? 'selected' : '' }}>Limit</option>
                                    <option value="STOP_LOSS" {{ old('price_type') == 'STOP_LOSS' ? 'selected' : '' }}>Stop Loss</option>
                                    <option value="STOP_LOSS_LIMIT" {{ old('price_type') == 'STOP_LOSS_LIMIT' ? 'selected' : '' }}>Stop Loss Limit</option>
                                </select>
                                @error('price_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3" id="priceField">
                            <label for="price" class="col-md-3 col-form-label">Price ($)</label>
                            <div class="col-md-9">
                                <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" 
                                       id="price" name="price" value="{{ old('price') }}" placeholder="Enter price">
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3" id="triggerPriceField">
                            <label for="trigger_price" class="col-md-3 col-form-label">Trigger Price ($)</label>
                            <div class="col-md-9">
                                <input type="number" step="0.01" class="form-control @error('trigger_price') is-invalid @enderror" 
                                       id="trigger_price" name="trigger_price" value="{{ old('trigger_price') }}" placeholder="Enter trigger price">
                                @error('trigger_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="quantity" class="col-md-3 col-form-label">Quantity <span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                       id="quantity" name="quantity" value="{{ old('quantity') }}" placeholder="Enter quantity" required>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="validity" class="col-md-3 col-form-label">Validity <span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <select class="form-select @error('validity') is-invalid @enderror" 
                                        id="validity" name="validity" required>
                                    <option value="DAY" {{ old('validity') == 'DAY' ? 'selected' : '' }}>Day</option>
                                    <option value="IOC" {{ old('validity') == 'IOC' ? 'selected' : '' }}>Immediate or Cancel (IOC)</option>
                                    <option value="GTC" {{ old('validity') == 'GTC' ? 'selected' : '' }}>Good Till Cancelled (GTC)</option>
                                    <option value="GTD" {{ old('validity') == 'GTD' ? 'selected' : '' }}>Good Till Date (GTD)</option>
                                </select>
                                @error('validity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3" id="validUntilField">
                            <label for="valid_until" class="col-md-3 col-form-label">Valid Until</label>
                            <div class="col-md-9">
                                <input type="date" class="form-control @error('valid_until') is-invalid @enderror" 
                                       id="valid_until" name="valid_until" value="{{ old('valid_until') }}">
                                @error('valid_until')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-9 offset-md-3">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6>Order Summary</h6>
                                        <div class="d-flex justify-content-between">
                                            <span>Estimated Total:</span>
                                            <strong id="estimatedTotal">$0.00</strong>
                                        </div>
                                        <small class="text-muted">Brokerage and taxes will be added</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Place Order
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show/hide price fields based on price type
    const priceType = document.getElementById('price_type');
    const priceField = document.getElementById('priceField');
    const triggerPriceField = document.getElementById('triggerPriceField');
    const validity = document.getElementById('validity');
    const validUntilField = document.getElementById('validUntilField');
    const quantity = document.getElementById('quantity');
    const price = document.getElementById('price');
    const equitySelect = document.getElementById('equity_id');
    const estimatedTotal = document.getElementById('estimatedTotal');

    function togglePriceFields() {
        const type = priceType.value;
        priceField.style.display = type === 'MARKET' ? 'none' : 'block';
        triggerPriceField.style.display = ['STOP_LOSS', 'STOP_LOSS_LIMIT'].includes(type) ? 'block' : 'none';
    }

    function toggleValidUntil() {
        validUntilField.style.display = validity.value === 'GTD' ? 'block' : 'none';
    }

    function calculateTotal() {
        const qty = parseFloat(quantity.value) || 0;
        let p = 0;
        
        if (priceType.value === 'MARKET') {
            const selected = equitySelect.options[equitySelect.selectedIndex];
            p = selected ? parseFloat(selected.dataset.price) || 0 : 0;
        } else {
            p = parseFloat(price.value) || 0;
        }
        
        const total = qty * p;
        estimatedTotal.textContent = '$' + total.toFixed(2);
    }

    priceType.addEventListener('change', togglePriceFields);
    validity.addEventListener('change', toggleValidUntil);
    quantity.addEventListener('input', calculateTotal);
    price.addEventListener('input', calculateTotal);
    equitySelect.addEventListener('change', function() {
        if (priceType.value === 'MARKET') {
            calculateTotal();
        }
    });

    // Initial setup
    togglePriceFields();
    toggleValidUntil();
    calculateTotal();
});
</script>
@endpush
@endsection