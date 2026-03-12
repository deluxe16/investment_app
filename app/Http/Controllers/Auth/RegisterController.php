<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    /**
     * Show customer registration form
     */
    public function showCustomerForm()
    {
        return view('auth.register', [
            'type' => 'customer',
            'step' => 1,
            'brokers' => []
        ]);
    }

    /**
     * Show broker registration form
     */
    public function showBrokerForm()
    {
        return view('auth.register', [
            'type' => 'broker',
            'step' => 1,
            'brokers' => []
        ]);
    }

    /**
     * Show sub-broker registration form
     */
    public function showSubBrokerForm()
    {
        // Get approved brokers for sub-broker to select
        $brokers = User::where('user_type', 'broker')
            ->where('status', 'approved')
            ->get(['id', 'name', 'email']);

        return view('auth.register', [
            'type' => 'sub_broker',
            'step' => 1,
            'brokers' => $brokers
        ]);
    }

    /**
     * Handle registration form submission
     */
    public function register(Request $request)
    {
        // Base validation rules for all user types
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'required|date',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'user_type' => 'required|in:customer,broker,sub_broker',
            'terms' => 'required|accepted',
        ];

        // Add broker-specific fields
        if ($request->user_type === 'broker') {
            $rules = array_merge($rules, [
                'company_name' => 'required|string|max:255',
                'license_number' => 'required|string|max:255',
                'business_address' => 'required|string|max:500',
                'contact_person' => 'required|string|max:255',
                'contact_email' => 'required|email|max:255',
                'contact_phone' => 'required|string|max:20',
                'commission_rate' => 'required|numeric|min:0|max:100',
            ]);
        }

        // Add sub-broker-specific fields
        if ($request->user_type === 'sub_broker') {
            $rules = array_merge($rules, [
                'broker_id' => 'required|exists:users,id',
                'sub_broker_code' => 'required|string|unique:sub_brokers,sub_broker_code',
                'commission_rate' => 'required|numeric|min:0|max:100',
                'contact_person' => 'required|string|max:255',
                'contact_email' => 'required|email|max:255',
                'contact_phone' => 'required|string|max:20',
                'office_address' => 'required|string|max:500',
                'bank_details' => 'nullable|json',
            ]);
        }

        // Validate the request
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('step', 3);
        }

        // Handle file uploads
        $documents = [];
        
        // Common documents for all types
        if ($request->hasFile('pan_card')) {
            $documents['pan_card'] = $request->file('pan_card')->store('kyc/pan', 'public');
        }
        if ($request->hasFile('aadhar_card')) {
            $documents['aadhar_card'] = $request->file('aadhar_card')->store('kyc/aadhar', 'public');
        }
        
        // Broker/Sub-broker specific documents
        if (in_array($request->user_type, ['broker', 'sub_broker'])) {
            if ($request->hasFile('license')) {
                $documents['license'] = $request->file('license')->store('licenses', 'public');
            }
            if ($request->hasFile('registration')) {
                $documents['registration'] = $request->file('registration')->store('registrations', 'public');
            }
            if ($request->hasFile('photo')) {
                $documents['photo'] = $request->file('photo')->store('photos', 'public');
            }
            if ($request->hasFile('signature')) {
                $documents['signature'] = $request->file('signature')->store('signatures', 'public');
            }
        }

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'user_type' => $request->user_type,
            'phone' => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'postal_code' => $request->postal_code,
            'parent_id' => $request->broker_id ?? null,
            'status' => 'pending', // All new accounts are pending approval
            'kyc_status' => $request->user_type === 'customer' ? 'pending' : 'not_required',
            'kyc_documents' => !empty($documents) ? json_encode($documents) : null,
        ]);

        // Create broker record if user is a broker
        if ($request->user_type === 'broker') {
            DB::table('brokers')->insert([
                'user_id' => $user->id,
                'broker_code' => 'BRK' . str_pad($user->id, 5, '0', STR_PAD_LEFT),
                'company_name' => $request->company_name,
                'license_number' => $request->license_number,
                'business_address' => $request->business_address,
                'contact_person' => $request->contact_person,
                'contact_email' => $request->contact_email,
                'contact_phone' => $request->contact_phone,
                'commission_rate' => $request->commission_rate,
                'bank_details' => $request->bank_details,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Create sub-broker record if user is a sub-broker
        if ($request->user_type === 'sub_broker') {
            DB::table('sub_brokers')->insert([
                'user_id' => $user->id,
                'broker_id' => $request->broker_id,
                'sub_broker_code' => $request->sub_broker_code,
                'name' => $request->name,
                'commission_rate' => $request->commission_rate,
                'contact_person' => $request->contact_person,
                'contact_email' => $request->contact_email,
                'contact_phone' => $request->contact_phone,
                'office_address' => $request->office_address,
                'bank_details' => $request->bank_details,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Log registration
        \Log::info('New user registered:', [
            'id' => $user->id,
            'email' => $user->email,
            'user_type' => $user->user_type,
        ]);

        // Send appropriate notification
        $message = 'Registration successful! ';
        if ($user->user_type === 'broker') {
            $message .= 'Your broker account is pending admin approval. You will be notified once approved.';
        } elseif ($user->user_type === 'sub_broker') {
            $message .= 'Your sub-broker account is pending broker approval. You will be notified once approved.';
        } else {
            $message .= 'Please complete your KYC verification to start trading.';
        }

        return redirect()->route('login')->with('success', $message);
    }

    /**
     * Show step form for multi-step registration
     */
    public function showStep($type, $step)
    {
        $validTypes = ['customer', 'broker', 'sub_broker'];
        if (!in_array($type, $validTypes) || !in_array($step, [1, 2, 3])) {
            abort(404);
        }

        $brokers = [];
        if ($type === 'sub_broker') {
            $brokers = User::where('user_type', 'broker')
                ->where('status', 'approved')
                ->get(['id', 'name', 'email']);
        }

        $oldData = session('registration_data', []);

        return view('auth.register', compact('type', 'step', 'brokers', 'oldData'));
    }
}