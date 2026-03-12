<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class SubBrokerController extends Controller
{
    /**
     * Display a listing of sub-brokers for the broker.
     */
    public function index()
    {
        $subBrokers = User::where('user_type', 'sub_broker')
                          ->where('broker_id', auth()->id())
                          ->paginate(10);
        
        return view('broker.sub-brokers.index', compact('subBrokers'));
    }

    /**
     * Display the specified sub-broker.
     */
    public function show(User $subBroker)
    {
        // Ensure the sub-broker belongs to the authenticated broker
        if ($subBroker->broker_id !== auth()->id()) {
            abort(403, 'Unauthorized access.');
        }

        // Get customers under this sub-broker
        $customers = User::where('user_type', 'customer')
                         ->where('sub_broker_id', $subBroker->id)
                         ->paginate(10);
        
        return view('broker.sub-brokers.show', compact('subBroker', 'customers'));
    }

    /**
     * Approve a sub-broker.
     */
    public function approve(User $subBroker)
    {
        // Ensure the sub-broker belongs to the authenticated broker
        if ($subBroker->broker_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Unauthorized access.');
        }

        $subBroker->update(['is_approved' => true]);

        // You might want to send an email notification here
        // Mail::to($subBroker->email)->send(new SubBrokerApproved($subBroker));

        return redirect()->route('broker.sub-brokers.show', $subBroker)
                        ->with('success', 'Sub-broker approved successfully.');
    }

    /**
     * Remove the specified sub-broker.
     */
    public function destroy(User $subBroker)
    {
        // Ensure the sub-broker belongs to the authenticated broker
        if ($subBroker->broker_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Unauthorized access.');
        }

        // Check if sub-broker has any customers
        $hasCustomers = User::where('user_type', 'customer')
                            ->where('sub_broker_id', $subBroker->id)
                            ->exists();

        if ($hasCustomers) {
            return redirect()->back()
                           ->with('error', 'Cannot delete sub-broker with associated customers.');
        }

        $subBroker->delete();

        return redirect()->route('broker.sub-brokers.index')
                        ->with('success', 'Sub-broker deleted successfully.');
    }
}