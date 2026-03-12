@extends('layouts.app')

@section('title', 'Create Equity')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2><i class="bi bi-plus-circle"></i> Create New Equity</h2>
    </div>
    <div class="col text-end">
        <a href="{{ route('equities.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('equities.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="symbol" class="form-label">Symbol *</label>
                <input type="text" class="form-control @error('symbol') is-invalid @enderror" 
                       id="symbol" name="symbol" value="{{ old('symbol') }}" required>
                @error('symbol')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="company_name" class="form-label">Company Name *</label>
                <input type="text" class="form-control @error('company_name') is-invalid @enderror" 
                       id="company_name" name="company_name" value="{{ old('company_name') }}" required>
                @error('company_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="sector" class="form-label">Sector</label>
                <input type="text" class="form-control @error('sector') is-invalid @enderror" 
                       id="sector" name="sector" value="{{ old('sector') }}">
                @error('sector')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="current_market_price" class="form-label">Current Market Price *</label>
                <input type="number" step="0.01" class="form-control @error('current_market_price') is-invalid @enderror" 
                       id="current_market_price" name="current_market_price" value="{{ old('current_market_price') }}" required>
                @error('current_market_price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Create Equity
            </button>
        </form>
    </div>
</div>
@endsection