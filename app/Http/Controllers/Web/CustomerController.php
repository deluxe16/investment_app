<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CustomerController extends Controller
{
    private $apiUrl;

    public function __construct()
    {
        $this->apiUrl = env('APP_URL', 'http://localhost:8000') . '/api';
    }

    /**
     * Display a listing of customers.
     */
    public function index(Request $request)
    {
        // Option 1: Direct database access (simpler, recommended for now)
        $customers = Customer::orderBy('name')->paginate($request->get('per_page', 10));
        
        // Option 2: Using API (uncomment if you want to use API)
        // try {
        //     $response = Http::get($this->apiUrl . '/customers', [
        //         'per_page' => $request->get('per_page', 10)
        //     ]);
        //     
        //     if ($response->successful()) {
        //         $customers = $response->json();
        //         // If the response is paginated, extract the data
        //         if (isset($customers['data'])) {
        //             $customers = $customers['data'];
        //         }
        //     } else {
        //         $customers = [];
        //         return redirect()->route('customers.index')
        //             ->with('error', 'Failed to fetch customers from API');
        //     }
        // } catch (\Exception $e) {
        //     return redirect()->route('customers.index')
        //         ->with('error', 'API connection failed: ' . $e->getMessage());
        // }

        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new customer.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created customer in database.
     */
    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string'
        ]);

        try {
            // Option 1: Direct database save
            $customer = Customer::create($validated);
            
            // Option 2: Using API (uncomment if you want to use API)
            // $response = Http::post($this->apiUrl . '/customers', $validated);
            // 
            // if (!$response->successful()) {
            //     return back()->withInput()
            //         ->withErrors($response->json()['errors'] ?? ['error' => 'Failed to create customer via API']);
            // }

            return redirect()->route('customers.index')
                ->with('success', 'Customer created successfully.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->withErrors(['error' => 'Failed to create customer: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified customer.
     */
    public function show($id)
    {
        try {
            // Option 1: Direct database access
            $customer = Customer::with('investments.equity')->findOrFail($id);
            
            // Get customer investments
            $investments = $customer->investments()->with('equity')->get();
            
            // Option 2: Using API (uncomment if you want to use API)
            // $response = Http::get($this->apiUrl . '/customers/' . $id);
            // 
            // if (!$response->successful()) {
            //     return redirect()->route('customers.index')
            //         ->with('error', 'Customer not found');
            // }
            // 
            // $customer = $response->json();
            // 
            // // Get customer investments
            // $investmentsResponse = Http::get($this->apiUrl . '/investments', [
            //     'customer_id' => $id,
            //     'per_page' => 100
            // ]);
            // 
            // $investments = $investmentsResponse->successful() 
            //     ? ($investmentsResponse->json()['data'] ?? []) 
            //     : [];

            return view('customers.show', compact('customer', 'investments'));

        } catch (\Exception $e) {
            return redirect()->route('customers.index')
                ->with('error', 'Customer not found');
        }
    }

    /**
     * Show the form for editing the specified customer.
     */
    public function edit($id)
    {
        try {
            // Option 1: Direct database access
            $customer = Customer::findOrFail($id);
            
            // Option 2: Using API (uncomment if you want to use API)
            // $response = Http::get($this->apiUrl . '/customers/' . $id);
            // 
            // if (!$response->successful()) {
            //     return redirect()->route('customers.index')
            //         ->with('error', 'Customer not found');
            // }
            // 
            // $customer = $response->json();

            return view('customers.edit', compact('customer'));

        } catch (\Exception $e) {
            return redirect()->route('customers.index')
                ->with('error', 'Customer not found');
        }
    }

    /**
     * Update the specified customer.
     */
    public function update(Request $request, $id)
    {
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string'
        ]);

        try {
            // Option 1: Direct database update
            $customer = Customer::findOrFail($id);
            $customer->update($validated);
            
            // Option 2: Using API (uncomment if you want to use API)
            // $response = Http::put($this->apiUrl . '/customers/' . $id, $validated);
            // 
            // if (!$response->successful()) {
            //     return back()->withInput()
            //         ->withErrors($response->json()['errors'] ?? ['error' => 'Failed to update customer via API']);
            // }

            return redirect()->route('customers.index')
                ->with('success', 'Customer updated successfully.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->withErrors(['error' => 'Failed to update customer: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified customer.
     */
    public function destroy($id)
    {
        try {
            // Option 1: Direct database delete
            $customer = Customer::findOrFail($id);
            
            // Check if customer has investments
            if ($customer->investments()->count() > 0) {
                return redirect()->route('customers.index')
                    ->with('error', 'Cannot delete customer with existing investments.');
            }
            
            $customer->delete();
            
            // Option 2: Using API (uncomment if you want to use API)
            // $response = Http::delete($this->apiUrl . '/customers/' . $id);
            // 
            // if (!$response->successful()) {
            //     return redirect()->route('customers.index')
            //         ->with('error', 'Failed to delete customer via API');
            // }

            return redirect()->route('customers.index')
                ->with('success', 'Customer deleted successfully.');

        } catch (\Exception $e) {
            return redirect()->route('customers.index')
                ->with('error', 'Failed to delete customer: ' . $e->getMessage());
        }
    }
}