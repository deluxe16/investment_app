@extends('layouts.app')

@section('title', 'KYC Verification')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0"><i class="bi bi-shield-check"></i> KYC Verification</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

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
                        <i class="bi bi-info-circle"></i> Please upload clear images of your documents for verification.
                        Accepted formats: JPG, PNG, PDF (Max 2MB each)
                    </div>

                    <form method="POST" action="{{ route('profile.kyc.upload') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="pan_card" class="form-label">
                                <i class="bi bi-credit-card"></i> PAN Card <span class="text-danger">*</span>
                            </label>
                            <input type="file" class="form-control @error('pan_card') is-invalid @enderror" 
                                   id="pan_card" name="pan_card" accept=".jpg,.jpeg,.png,.pdf" required>
                            @error('pan_card')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Upload your PAN card (front side)</small>
                        </div>

                        <div class="mb-3">
                            <label for="aadhar_card" class="form-label">
                                <i class="bi bi-credit-card-2-front"></i> Aadhar Card <span class="text-danger">*</span>
                            </label>
                            <input type="file" class="form-control @error('aadhar_card') is-invalid @enderror" 
                                   id="aadhar_card" name="aadhar_card" accept=".jpg,.jpeg,.png,.pdf" required>
                            @error('aadhar_card')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Upload your Aadhar card (front side)</small>
                        </div>

                        <div class="mb-3">
                            <label for="address_proof" class="form-label">
                                <i class="bi bi-house"></i> Address Proof (Optional)
                            </label>
                            <input type="file" class="form-control @error('address_proof') is-invalid @enderror" 
                                   id="address_proof" name="address_proof" accept=".jpg,.jpeg,.png,.pdf">
                            @error('address_proof')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Upload utility bill, bank statement, or passport</small>
                        </div>

                        <div class="mb-3">
                            <label for="photo" class="form-label">
                                <i class="bi bi-camera"></i> Passport Size Photo
                            </label>
                            <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                                   id="photo" name="photo" accept=".jpg,.jpeg,.png">
                            @error('photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="signature" class="form-label">
                                <i class="bi bi-pencil"></i> Signature
                            </label>
                            <input type="file" class="form-control @error('signature') is-invalid @enderror" 
                                   id="signature" name="signature" accept=".jpg,.jpeg,.png">
                            @error('signature')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input @error('confirm') is-invalid @enderror" 
                                   id="confirm" name="confirm" required>
                            <label class="form-check-label" for="confirm">
                                I confirm that the documents uploaded are genuine and belong to me
                            </label>
                            @error('confirm')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('profile.show') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Profile
                            </a>
                            <button type="submit" class="btn btn-info">
                                <i class="bi bi-upload"></i> Upload Documents
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection