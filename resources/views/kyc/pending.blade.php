@extends('layouts.app')

@section('title', 'KYC Pending')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-header bg-warning">
                    <h4 class="mb-0"><i class="bi bi-shield-check"></i> KYC Verification Pending</h4>
                </div>
                <div class="card-body py-5">
                    <i class="bi bi-clock-history fs-1 text-warning mb-3"></i>
                    <h5>Your KYC verification is in progress</h5>
                    <p class="text-muted">We are reviewing your documents. This usually takes 1-2 business days.</p>
                    
                    <div class="mt-4">
                        <a href="{{ route('profile.show') }}" class="btn btn-primary">
                            <i class="bi bi-person"></i> Go to Profile
                        </a>
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                            <i class="bi bi-speedometer2"></i> Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection