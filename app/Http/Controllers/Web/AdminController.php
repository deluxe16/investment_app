<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of brokers pending approval.
     */
    public function brokers()
    {
        $brokers = User::where('user_type', 'broker')
                      ->where('is_approved', false)
                      ->paginate(10);
        
        $approvedBrokers = User::where('user_type', 'broker')
                               ->where('is_approved', true)
                               ->paginate(10);
        
        return view('admin.brokers', compact('brokers', 'approvedBrokers'));
    }

    /**
     * Approve a broker.
     */
    public function approveBroker(User $broker)
    {
        if ($broker->user_type !== 'broker') {
            return redirect()->back()->with('error', 'Invalid user type.');
        }

        $broker->update(['is_approved' => true]);

        // You might want to send an email notification here
        // Mail::to($broker->email)->send(new BrokerApproved($broker));

        return redirect()->route('admin.brokers')
                        ->with('success', 'Broker approved successfully.');
    }

    /**
     * Display a listing of sub-brokers.
     */
    public function subBrokers()
    {
        $subBrokers = User::where('user_type', 'sub_broker')
                          ->with('broker') // if you have a relationship defined
                          ->paginate(10);
        
        return view('admin.sub-brokers', compact('subBrokers'));
    }

    /**
     * Display a listing of customers.
     */
    public function customers()
    {
        $customers = User::where('user_type', 'customer')
                         ->with('subBroker') // if you have a relationship defined
                         ->paginate(10);
        
        return view('admin.customers', compact('customers'));
    }

    /**
     * Display reports.
     */
    public function reports()
    {
        $totalUsers = User::count();
        $totalBrokers = User::where('user_type', 'broker')->count();
        $totalSubBrokers = User::where('user_type', 'sub_broker')->count();
        $totalCustomers = User::where('user_type', 'customer')->count();
        
        $recentUsers = User::latest()->take(10)->get();
        
        return view('admin.reports', compact(
            'totalUsers', 
            'totalBrokers', 
            'totalSubBrokers', 
            'totalCustomers',
            'recentUsers'
        ));
    }
}