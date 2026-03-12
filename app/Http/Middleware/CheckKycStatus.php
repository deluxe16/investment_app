<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckKycStatus
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        
        if ($user->user_type === 'customer' && $user->kyc_status !== 'approved') {
            return redirect()->route('kyc.pending')
                ->with('warning', 'Please complete your KYC verification to start trading.');
        }

        return $next($request);
    }
}