<!-- Around line where purchase_date is displayed -->
<div class="mb-3">
    <label for="purchase_date" class="form-label">Purchase Date <span class="text-danger">*</span></label>
    <input type="date" 
           class="form-control @error('purchase_date') is-invalid @enderror" 
           id="purchase_date" name="purchase_date" 
           value="{{ old('purchase_date', $investment->purchase_date ? $investment->purchase_date->format('Y-m-d') : date('Y-m-d')) }}" 
           required>
    @error('purchase_date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>