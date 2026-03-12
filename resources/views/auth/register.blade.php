@extends('layouts.app')

@section('title', 'Register as ' . ucfirst($type))

@push('styles')
<style>
    .register-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px 10px 0 0 !important;
    }
    .password-strength {
        height: 5px;
        transition: all 0.3s;
        border-radius: 3px;
        margin-top: 5px;
    }
    .password-strength.weak { background-color: #dc3545; width: 25%; }
    .password-strength.medium { background-color: #ffc107; width: 50%; }
    .password-strength.strong { background-color: #28a745; width: 75%; }
    .password-strength.very-strong { background-color: #20c997; width: 100%; }
    .form-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
    .section-title {
        color: #495057;
        font-size: 1.1rem;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #dee2e6;
    }
    .section-title i {
        color: #667eea;
        margin-right: 8px;
    }
    #submitBtn {
        display: none;
    }
    #submitBtn.btn-success {
        background-color: #28a745;
        border-color: #28a745;
        color: white;
    }
    #submitBtn.btn-success:hover {
        background-color: #218838;
        border-color: #1e7e34;
    }
    .is-invalid {
        border-color: #dc3545;
    }
    .invalid-feedback {
        display: block;
        width: 100%;
        margin-top: 0.25rem;
        font-size: 0.875em;
        color: #dc3545;
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Progress Steps -->
            <div class="mb-4">
                <div class="d-flex justify-content-between">
                    <div class="text-center {{ ($step ?? 1) >= 1 ? 'text-primary' : 'text-muted' }}">
                        <div class="rounded-circle bg-{{ ($step ?? 1) >= 1 ? 'primary' : 'light' }} text-white d-inline-flex align-items-center justify-content-center" 
                             style="width: 40px; height: 40px;">1</div>
                        <div class="mt-2"><small>Account Info</small></div>
                    </div>
                    <div class="flex-grow-1 mx-2 mt-3">
                        <div class="progress" style="height: 4px;">
                            @php
                                $progressWidth = '0%';
                                if(isset($step)) {
                                    if($step == 1) $progressWidth = '0%';
                                    elseif($step == 2) $progressWidth = '50%';
                                    elseif($step == 3) $progressWidth = '100%';
                                }
                            @endphp
                            <div class="progress-bar bg-primary" style="width: {{ $progressWidth }}"></div>
                        </div>
                    </div>
                    <div class="text-center {{ ($step ?? 1) >= 2 ? 'text-primary' : 'text-muted' }}">
                        <div class="rounded-circle bg-{{ ($step ?? 1) >= 2 ? 'primary' : 'light' }} text-white d-inline-flex align-items-center justify-content-center" 
                             style="width: 40px; height: 40px;">2</div>
                        <div class="mt-2"><small>Personal Details</small></div>
                    </div>
                    <div class="flex-grow-1 mx-2 mt-3">
                        <div class="progress" style="height: 4px;">
                            <div class="progress-bar bg-primary" style="width: {{ ($step ?? 1) == 3 ? '100%' : '0%' }}"></div>
                        </div>
                    </div>
                    <div class="text-center {{ ($step ?? 1) >= 3 ? 'text-primary' : 'text-muted' }}">
                        <div class="rounded-circle bg-{{ ($step ?? 1) >= 3 ? 'primary' : 'light' }} text-white d-inline-flex align-items-center justify-content-center" 
                             style="width: 40px; height: 40px;">3</div>
                        <div class="mt-2"><small>Verification</small></div>
                    </div>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header register-header text-white py-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-person-plus fs-2 me-3"></i>
                        <div>
                            <h4 class="mb-0">Register as {{ ucfirst($type) }}</h4>
                            <small class="opacity-75">Join our investment community</small>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register.submit') }}" id="registrationForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="user_type" value="{{ $type }}">
                        <input type="hidden" name="step" value="{{ $step ?? 1 }}" id="currentStep">

                        <!-- Step 1: Account Information (Common for all users) -->
                        <div class="form-section step-1">
                            <h5 class="section-title">
                                <i class="bi bi-envelope"></i> Account Information
                            </h5>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">
                                        <i class="bi bi-person"></i> Full Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" 
                                           placeholder="Enter your full name" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">
                                        <i class="bi bi-envelope"></i> Email Address <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}" 
                                           placeholder="you@example.com" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">
                                        <i class="bi bi-telephone"></i> Phone Number <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" name="phone" value="{{ old('phone') }}" 
                                           placeholder="+1 234 567 8900" required>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="date_of_birth" class="form-label">
                                        <i class="bi bi-calendar"></i> Date of Birth <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" 
                                           id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}" required>
                                    @error('date_of_birth')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label">
                                        <i class="bi bi-lock"></i> Password <span class="text-danger">*</span>
                                    </label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" placeholder="********" required>
                                    <div class="password-strength" id="passwordStrength"></div>
                                    <small class="text-muted">Minimum 8 characters with at least one number and one letter</small>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="password_confirmation" class="form-label">
                                        <i class="bi bi-lock"></i> Confirm Password <span class="text-danger">*</span>
                                    </label>
                                    <input type="password" class="form-control" 
                                           id="password_confirmation" name="password_confirmation" 
                                           placeholder="********" required>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2: Personal Details (Common for all users) -->
                        <div class="form-section step-2 d-none">
                            <h5 class="section-title">
                                <i class="bi bi-person-vcard"></i> Personal Details
                            </h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="address" class="form-label">
                                        <i class="bi bi-house"></i> Address <span class="text-danger">*</span>
                                    </label>
                                    <textarea class="form-control @error('address') is-invalid @enderror" 
                                              id="address" name="address" rows="2" 
                                              placeholder="Your residential address" required>{{ old('address') }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="city" class="form-label">
                                        <i class="bi bi-building"></i> City <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('city') is-invalid @enderror" 
                                           id="city" name="city" value="{{ old('city') }}" 
                                           placeholder="Your city" required>
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="state" class="form-label">State</label>
                                    <input type="text" class="form-control" id="state" name="state" 
                                           value="{{ old('state') }}" placeholder="State">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="country" class="form-label">Country</label>
                                    <input type="text" class="form-control" id="country" name="country" 
                                           value="{{ old('country') }}" placeholder="Country">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="postal_code" class="form-label">Postal Code</label>
                                    <input type="text" class="form-control" id="postal_code" name="postal_code" 
                                           value="{{ old('postal_code') }}" placeholder="Postal code">
                                </div>
                            </div>
                        </div>

                        <!-- BROKER SPECIFIC FIELDS - Step 2 Extension -->
                        @if($type === 'broker')
                        <div class="form-section step-2 d-none">
                            <h5 class="section-title">
                                <i class="bi bi-building"></i> Business Details
                            </h5>

                            <div class="mb-3">
                                <label for="company_name" class="form-label">
                                    <i class="bi bi-building"></i> Company Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('company_name') is-invalid @enderror" 
                                       id="company_name" name="company_name" value="{{ old('company_name') }}" 
                                       placeholder="Your company name" required>
                                @error('company_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="license_number" class="form-label">
                                    <i class="bi bi-file-text"></i> License Number <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('license_number') is-invalid @enderror" 
                                       id="license_number" name="license_number" value="{{ old('license_number') }}" 
                                       placeholder="Your business license number" required>
                                @error('license_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="business_address" class="form-label">
                                    <i class="bi bi-geo-alt"></i> Business Address <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control @error('business_address') is-invalid @enderror" 
                                          id="business_address" name="business_address" rows="3" 
                                          placeholder="Your business address" required>{{ old('business_address') }}</textarea>
                                @error('business_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="contact_person" class="form-label">
                                    <i class="bi bi-person"></i> Contact Person <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('contact_person') is-invalid @enderror" 
                                       id="contact_person" name="contact_person" value="{{ old('contact_person') }}" 
                                       placeholder="Full name of contact person" required>
                                @error('contact_person')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="contact_email" class="form-label">
                                    <i class="bi bi-envelope"></i> Contact Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control @error('contact_email') is-invalid @enderror" 
                                       id="contact_email" name="contact_email" value="{{ old('contact_email') }}" 
                                       placeholder="contact@company.com" required>
                                @error('contact_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="contact_phone" class="form-label">
                                    <i class="bi bi-telephone"></i> Contact Phone <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('contact_phone') is-invalid @enderror" 
                                       id="contact_phone" name="contact_phone" value="{{ old('contact_phone') }}" 
                                       placeholder="+1 234 567 8900" required>
                                @error('contact_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="commission_rate" class="form-label">
                                    <i class="bi bi-percent"></i> Commission Rate (%) <span class="text-danger">*</span>
                                </label>
                                <input type="number" step="0.01" min="0" max="100" 
                                       class="form-control @error('commission_rate') is-invalid @enderror" 
                                       id="commission_rate" name="commission_rate" value="{{ old('commission_rate', 2.5) }}" 
                                       placeholder="Enter commission rate" required>
                                @error('commission_rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Your commission percentage (e.g., 2.5 for 2.5%)</small>
                            </div>

                            <div class="mb-3">
                                <label for="bank_details" class="form-label">
                                    <i class="bi bi-bank"></i> Bank Details (Optional)
                                </label>
                                <textarea class="form-control @error('bank_details') is-invalid @enderror" 
                                          id="bank_details" name="bank_details" rows="3" 
                                          placeholder="Bank name, account number, IFSC code, etc.">{{ old('bank_details') }}</textarea>
                                @error('bank_details')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        @endif

                        <!-- SUB-BROKER SPECIFIC FIELDS - Step 2 Extension -->
                        @if($type === 'sub_broker')
                        <div class="form-section step-2 d-none">
                            <h5 class="section-title">
                                <i class="bi bi-briefcase"></i> Broker Association
                            </h5>

                            <div class="mb-3">
                                <label for="broker_id" class="form-label">
                                    <i class="bi bi-building"></i> Select Broker <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('broker_id') is-invalid @enderror" 
                                        id="broker_id" name="broker_id" required>
                                    <option value="">Choose a broker to associate with</option>
                                    @foreach($brokers as $broker)
                                        <option value="{{ $broker->id }}" {{ old('broker_id') == $broker->id ? 'selected' : '' }}>
                                            {{ $broker->name }} ({{ $broker->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('broker_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Your registration will be sent to this broker for approval</small>
                            </div>

                            <h5 class="section-title mt-4">
                                <i class="bi bi-code-square"></i> Sub-Broker Details
                            </h5>

                            <div class="mb-3">
                                <label for="sub_broker_code" class="form-label">
                                    <i class="bi bi-code-square"></i> Sub-Broker Code <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('sub_broker_code') is-invalid @enderror" 
                                       id="sub_broker_code" name="sub_broker_code" value="{{ old('sub_broker_code') }}" 
                                       placeholder="Enter unique code (e.g., SB001)" required>
                                @error('sub_broker_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Unique identifier for your sub-broker account</small>
                            </div>

                            <div class="mb-3">
                                <label for="commission_rate" class="form-label">
                                    <i class="bi bi-percent"></i> Commission Rate (%) <span class="text-danger">*</span>
                                </label>
                                <input type="number" step="0.01" min="0" max="100" 
                                       class="form-control @error('commission_rate') is-invalid @enderror" 
                                       id="commission_rate" name="commission_rate" value="{{ old('commission_rate', 0.25) }}" 
                                       placeholder="Enter commission rate" required>
                                @error('commission_rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Your commission percentage (e.g., 0.25 for 0.25%)</small>
                            </div>

                            <h5 class="section-title mt-4">
                                <i class="bi bi-person-badge"></i> Contact Information
                            </h5>

                            <div class="mb-3">
                                <label for="contact_person" class="form-label">
                                    <i class="bi bi-person"></i> Contact Person <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('contact_person') is-invalid @enderror" 
                                       id="contact_person" name="contact_person" value="{{ old('contact_person') }}" 
                                       placeholder="Full name of contact person" required>
                                @error('contact_person')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="contact_email" class="form-label">
                                    <i class="bi bi-envelope"></i> Contact Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control @error('contact_email') is-invalid @enderror" 
                                       id="contact_email" name="contact_email" value="{{ old('contact_email') }}" 
                                       placeholder="contact@example.com" required>
                                @error('contact_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="contact_phone" class="form-label">
                                    <i class="bi bi-telephone"></i> Contact Phone <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('contact_phone') is-invalid @enderror" 
                                       id="contact_phone" name="contact_phone" value="{{ old('contact_phone') }}" 
                                       placeholder="+1 234 567 8900" required>
                                @error('contact_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="office_address" class="form-label">
                                    <i class="bi bi-building"></i> Office Address <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control @error('office_address') is-invalid @enderror" 
                                          id="office_address" name="office_address" rows="3" 
                                          placeholder="Your office address" required>{{ old('office_address') }}</textarea>
                                @error('office_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="bank_details" class="form-label">
                                    <i class="bi bi-bank"></i> Bank Details (Optional)
                                </label>
                                <textarea class="form-control @error('bank_details') is-invalid @enderror" 
                                          id="bank_details" name="bank_details" rows="3" 
                                          placeholder="Bank name, account number, IFSC code, etc.">{{ old('bank_details') }}</textarea>
                                @error('bank_details')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">For commission payments</small>
                            </div>
                        </div>
                        @endif

                        <!-- Step 3: Verification Documents -->
                        <div class="form-section step-3 d-none">
                            <h5 class="section-title">
                                <i class="bi bi-shield-check"></i> Verification Documents
                            </h5>

                            @if($type === 'customer')
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Please upload clear images of your documents for KYC verification.
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-credit-card"></i> PAN Card <span class="text-danger">*</span>
                                </label>
                                <input type="file" class="form-control @error('pan_card') is-invalid @enderror" 
                                       name="pan_card" accept=".jpg,.jpeg,.png,.pdf" required>
                                @error('pan_card')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Accepted formats: JPG, PNG, PDF (Max 2MB)</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-credit-card-2-front"></i> Aadhar Card <span class="text-danger">*</span>
                                </label>
                                <input type="file" class="form-control @error('aadhar_card') is-invalid @enderror" 
                                       name="aadhar_card" accept=".jpg,.jpeg,.png,.pdf" required>
                                @error('aadhar_card')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            @endif

                            @if(in_array($type, ['broker', 'sub_broker']))
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Please upload clear images of your business documents for verification.
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-file-text"></i> Business License <span class="text-danger">*</span>
                                </label>
                                <input type="file" class="form-control @error('license') is-invalid @enderror" 
                                       name="license" accept=".jpg,.jpeg,.png,.pdf" required>
                                @error('license')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Upload your business license (JPG, PNG, PDF, Max 2MB)</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-building"></i> Company Registration <span class="text-danger">*</span>
                                </label>
                                <input type="file" class="form-control @error('registration') is-invalid @enderror" 
                                       name="registration" accept=".jpg,.jpeg,.png,.pdf" required>
                                @error('registration')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Upload your company registration certificate</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-person-badge"></i> Photo ID (Optional)
                                </label>
                                <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                                       name="photo" accept=".jpg,.jpeg,.png">
                                @error('photo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-pencil"></i> Signature (Optional)
                                </label>
                                <input type="file" class="form-control @error('signature') is-invalid @enderror" 
                                       name="signature" accept=".jpg,.jpeg,.png">
                                @error('signature')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            @endif
                        </div>

                        <!-- Navigation Buttons -->
                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-secondary" id="prevBtn" onclick="prevStep()" style="display: none;">
                                <i class="bi bi-arrow-left"></i> Previous
                            </button>
                            <button type="button" class="btn btn-primary" id="nextBtn" onclick="nextStep()">
                                Next <i class="bi bi-arrow-right"></i>
                            </button>
                            <button type="submit" class="btn btn-success" id="submitBtn" style="display: none;">
                                <i class="bi bi-check-circle"></i> Complete Registration
                            </button>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="mt-4 text-center">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input @error('terms') is-invalid @enderror" 
                                       id="terms" name="terms" required>
                                <label class="form-check-label" for="terms">
                                    I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Terms of Service</a> 
                                    and <a href="#" data-bs-toggle="modal" data-bs-target="#privacyModal">Privacy Policy</a>
                                </label>
                                @error('terms')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Login Link -->
                        <div class="text-center mt-3">
                            <p class="mb-0">
                                Already have an account? 
                                <a href="{{ route('login') }}" class="text-primary fw-bold">Login here</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Info Alert -->
            <div class="alert alert-{{ $type === 'customer' ? 'info' : 'warning' }} mt-3">
                <div class="d-flex">
                    <i class="bi bi-info-circle fs-4 me-3"></i>
                    <div>
                        <strong>Registration Information:</strong>
                        @if($type === 'broker')
                            <p class="mb-0">Your broker account will be reviewed by admin. You'll receive an email once approved.</p>
                        @elseif($type === 'sub_broker')
                            <p class="mb-0">Your registration will be sent to the selected broker for approval. You'll receive an email once approved.</p>
                        @else
                            <p class="mb-0">You'll need to complete KYC verification before you can start trading. Upload your documents in step 3.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Terms Modal -->
<div class="modal fade" id="termsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Terms of Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Your terms of service content goes here...</p>
            </div>
        </div>
    </div>
</div>

<!-- Privacy Modal -->
<div class="modal fade" id="privacyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Privacy Policy</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Your privacy policy content goes here...</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Multi-step form navigation
let currentStep = 1;
const totalSteps = 3;

function showStep(step) {
    // Hide all steps
    document.querySelectorAll('.form-section').forEach(section => {
        section.classList.add('d-none');
    });
    
    // Show current step
    document.querySelector(`.step-${step}`).classList.remove('d-none');
    
    // Update buttons
    document.getElementById('prevBtn').style.display = step === 1 ? 'none' : 'inline-block';
    
    if (step === totalSteps) {
        document.getElementById('nextBtn').style.display = 'none';
        document.getElementById('submitBtn').style.display = 'inline-block';
    } else {
        document.getElementById('nextBtn').style.display = 'inline-block';
        document.getElementById('submitBtn').style.display = 'none';
    }
    
    // Update current step input
    document.getElementById('currentStep').value = step;
}

function nextStep() {
    if (currentStep < totalSteps) {
        // Validate current step before proceeding
        if (validateStep(currentStep)) {
            currentStep++;
            showStep(currentStep);
        }
    }
}

function prevStep() {
    if (currentStep > 1) {
        currentStep--;
        showStep(currentStep);
    }
}

function validateStep(step) {
    let isValid = true;
    const currentStepElements = document.querySelector(`.step-${step}`).querySelectorAll('[required]');
    
    // Remove any existing custom error messages
    document.querySelectorAll('.custom-invalid-feedback').forEach(el => el.remove());
    
    currentStepElements.forEach(element => {
        element.classList.remove('is-invalid');
        
        if (element.type === 'file') {
            if (!element.files || element.files.length === 0) {
                element.classList.add('is-invalid');
                isValid = false;
                
                // Add error message
                const errorDiv = document.createElement('div');
                errorDiv.className = 'invalid-feedback custom-invalid-feedback';
                errorDiv.textContent = 'This file is required';
                element.parentNode.appendChild(errorDiv);
            }
        } else if (!element.value.trim()) {
            element.classList.add('is-invalid');
            isValid = false;
            
            // Add error message
            const errorDiv = document.createElement('div');
            errorDiv.className = 'invalid-feedback custom-invalid-feedback';
            errorDiv.textContent = 'This field is required';
            element.parentNode.appendChild(errorDiv);
        }
    });
    
    if (!isValid) {
        Swal.fire({
            icon: 'warning',
            title: 'Incomplete Form',
            text: 'Please fill in all required fields',
            timer: 2000,
            showConfirmButton: false
        });
    }
    
    return isValid;
}

// Password strength meter
document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    const strengthBar = document.getElementById('passwordStrength');
    
    let strength = 0;
    
    // Check length
    if (password.length >= 8) strength += 25;
    if (password.length >= 10) strength += 25;
    
    // Check for numbers
    if (/\d/.test(password)) strength += 25;
    
    // Check for special characters
    if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength += 25;
    
    // Update strength bar
    strengthBar.className = 'password-strength';
    if (strength <= 25) {
        strengthBar.classList.add('weak');
    } else if (strength <= 50) {
        strengthBar.classList.add('medium');
    } else if (strength <= 75) {
        strengthBar.classList.add('strong');
    } else {
        strengthBar.classList.add('very-strong');
    }
});

// Phone number formatting
document.getElementById('phone').addEventListener('input', function(e) {
    let x = e.target.value.replace(/\D/g, '').match(/(\d{0,3})(\d{0,3})(\d{0,4})/);
    e.target.value = !x[2] ? x[1] : '(' + x[1] + ') ' + x[2] + (x[3] ? '-' + x[3] : '');
});

// Email availability check
let emailTimeout;
document.getElementById('email').addEventListener('input', function() {
    clearTimeout(emailTimeout);
    const email = this.value;
    
    if (email.length > 5 && email.includes('@')) {
        emailTimeout = setTimeout(() => {
            fetch(`/check-email?email=${email}`)
                .then(response => response.json())
                .then(data => {
                    if (data.exists) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Email Already Exists',
                            text: 'This email is already registered. Please use a different email or login.',
                            timer: 3000,
                            showConfirmButton: false
                        });
                    }
                })
                .catch(error => console.error('Error checking email:', error));
        }, 500);
    }
});

// Initialize first step
showStep(1);

// Form submission handler - FIXED VERSION
document.getElementById('registrationForm').addEventListener('submit', function(e) {
    // Check if we're on the final step
    if (currentStep === totalSteps) {
        // Validate step 3
        if (!validateStep(3)) {
            e.preventDefault();
            return;
        }
        
        // Check terms
        const termsCheckbox = document.getElementById('terms');
        if (!termsCheckbox.checked) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Terms & Conditions',
                text: 'Please agree to the Terms of Service and Privacy Policy'
            });
            return;
        }
        
        // Show loading and submit
        Swal.fire({
            title: 'Processing Registration',
            html: 'Please wait while we create your account...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
                // The form will submit naturally - don't call e.preventDefault()
            }
        });
        
        // Let the form submit naturally
        return true;
    } else {
        // If not on final step, prevent submission
        e.preventDefault();
        Swal.fire({
            icon: 'info',
            title: 'Complete All Steps',
            text: 'Please complete all steps before submitting',
            timer: 2000,
            showConfirmButton: false
        });
    }
});

// Ensure submit button works
document.getElementById('submitBtn').addEventListener('click', function() {
    // This will trigger the form's submit event
    document.getElementById('registrationForm').dispatchEvent(new Event('submit'));
});

// Show success message if exists
@if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Registration Successful!',
        text: '{{ session('success') }}',
        timer: 5000,
        showConfirmButton: true
    });
@endif

// Show error message if exists
@if($errors->any())
    Swal.fire({
        icon: 'error',
        title: 'Registration Failed',
        html: '<ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
        confirmButtonText: 'OK'
    });
@endif
</script>
@endpush