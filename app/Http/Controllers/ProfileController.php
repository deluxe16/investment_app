<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    /**
     * Show the user's profile
     */
    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    /**
     * Show the form for editing the profile
     */
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Update the user's profile
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'postal_code' => $request->postal_code,
        ]);

        // Log activity
        if (method_exists($user, 'logActivity')) {
            $user->logActivity(
                'profile_update',
                'Profile updated',
                "User updated their profile information"
            );
        }

        return redirect()->route('profile.show')
            ->with('success', 'Profile updated successfully!');
    }

    /**
     * Show change password form
     */
    public function changePassword()
    {
        return view('profile.change-password');
    }

    /**
     * Update user's password
     */
    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();

        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()
                ->withErrors(['current_password' => 'Current password is incorrect'])
                ->withInput();
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        // Log activity
        if (method_exists($user, 'logActivity')) {
            $user->logActivity(
                'password_change',
                'Password changed',
                "User changed their password"
            );
        }

        return redirect()->route('profile.show')
            ->with('success', 'Password changed successfully!');
    }

    /**
     * Show KYC upload form
     */
    public function kyc()
    {
        $user = Auth::user();
        return view('profile.kyc', compact('user'));
    }

    /**
     * Upload KYC documents
     */
    public function uploadKyc(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pan_card' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'aadhar_card' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'address_proof' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'photo' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'signature' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'confirm' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();
        $documents = json_decode($user->kyc_documents ?? '{}', true);

        // Upload files
        if ($request->hasFile('pan_card')) {
            $documents['pan_card'] = $request->file('pan_card')->store('kyc/pan', 'public');
        }
        if ($request->hasFile('aadhar_card')) {
            $documents['aadhar_card'] = $request->file('aadhar_card')->store('kyc/aadhar', 'public');
        }
        if ($request->hasFile('address_proof')) {
            $documents['address_proof'] = $request->file('address_proof')->store('kyc/address', 'public');
        }
        if ($request->hasFile('photo')) {
            $documents['photo'] = $request->file('photo')->store('kyc/photo', 'public');
        }
        if ($request->hasFile('signature')) {
            $documents['signature'] = $request->file('signature')->store('kyc/signature', 'public');
        }

        $user->update([
            'kyc_documents' => json_encode($documents),
            'kyc_status' => 'pending'
        ]);

        // Log activity
        if (method_exists($user, 'logActivity')) {
            $user->logActivity(
                'kyc_upload',
                'KYC documents uploaded',
                "User uploaded KYC documents for verification"
            );
        }

        return redirect()->route('profile.show')
            ->with('success', 'KYC documents uploaded successfully! They will be verified soon.');
    }
}