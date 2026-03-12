<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Investment;
use App\Models\Customer;
use App\Models\Equity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class InvestmentController extends Controller
{
    private $apiUrl;

    public function __construct()
    {
        $this->apiUrl = env('APP_URL', 'http://localhost:8000') . '/api';
    }

    /**
     * Display a listing of investments.
     */
    public function index(Request $request)
    {
        // Direct database access with eager loading
        $query = Investment::with(['customer', 'equity']);
        
        // Apply filters if provided
        if ($request->has('customer_id') && $request->customer_id != '') {
            $query->where('customer_id', $request->customer_id);
        }
        
        if ($request->has('equity_id') && $request->equity_id != '') {
            $query->where('equity_id', $request->equity_id);
        }
        
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('purchase_date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('purchase_date', '<=', $request->date_to);
        }
        
        $investments = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));
        
        // Get customers and equities for filters
        $customers = Customer::orderBy('name')->get();
        $equities = Equity::orderBy('symbol')->get();

        return view('investments.index', compact('investments', 'customers', 'equities'));
    }

    /**
     * Show the form for creating a new investment.
     */
    public function create(Request $request)
    {
        // Get customers and equities for dropdowns
        $customers = Customer::orderBy('name')->get();
        $equities = Equity::orderBy('symbol')->get();
        
        // Pre-select customer if ID is provided
        $selectedCustomerId = $request->get('customer_id');

        return view('investments.create', compact('customers', 'equities', 'selectedCustomerId'));
    }

    /**
     * Store a newly created investment.
     */
    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'equity_id' => 'required|exists:equities,id',
            'quantity' => 'required|numeric|min:0.01',
            'purchase_price' => 'required|numeric|min:0.01',
            'purchase_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        try {
            // Create investment
            $investment = Investment::create($validated);

            return redirect()->route('investments.index')
                ->with('success', 'Investment created successfully.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->withErrors(['error' => 'Failed to create investment: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified investment.
     */
    public function show($id)
    {
        try {
            // Find the investment with relationships
            $investment = Investment::with(['customer', 'equity'])->find($id);
            
            // Check if investment exists
            if (!$investment) {
                return redirect()->route('investments.index')
                    ->with('error', 'Investment not found');
            }
            
            return view('investments.show', compact('investment'));

        } catch (\Exception $e) {
            return redirect()->route('investments.index')
                ->with('error', 'Investment not found');
        }
    }

    /**
     * Show the form for editing the specified investment.
     */
    public function edit($id)
    {
        try {
            // Find the investment
            $investment = Investment::find($id);
            
            // Check if investment exists
            if (!$investment) {
                return redirect()->route('investments.index')
                    ->with('error', 'Investment not found');
            }
            
            // Get customers and equities for dropdowns
            $customers = Customer::orderBy('name')->get();
            $equities = Equity::orderBy('symbol')->get();

            return view('investments.edit', compact('investment', 'customers', 'equities'));

        } catch (\Exception $e) {
            return redirect()->route('investments.index')
                ->with('error', 'Investment not found');
        }
    }

    /**
     * Update the specified investment.
     */
    public function update(Request $request, $id)
    {
        try {
            // Find the investment
            $investment = Investment::find($id);
            
            // Check if investment exists
            if (!$investment) {
                return redirect()->route('investments.index')
                    ->with('error', 'Investment not found');
            }
            
            // Validate the request
            $validated = $request->validate([
                'customer_id' => 'required|exists:customers,id',
                'equity_id' => 'required|exists:equities,id',
                'quantity' => 'required|numeric|min:0.01',
                'purchase_price' => 'required|numeric|min:0.01',
                'purchase_date' => 'required|date',
                'notes' => 'nullable|string'
            ]);

            // Update investment
            $investment->update($validated);

            return redirect()->route('investments.index')
                ->with('success', 'Investment updated successfully.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->withErrors(['error' => 'Failed to update investment: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified investment.
     */
    public function destroy($id)
    {
        try {
            // Find the investment
            $investment = Investment::find($id);
            
            // Check if investment exists
            if (!$investment) {
                return redirect()->route('investments.index')
                    ->with('error', 'Investment not found');
            }
            
            // Delete investment
            $investment->delete();

            return redirect()->route('investments.index')
                ->with('success', 'Investment deleted successfully.');

        } catch (\Exception $e) {
            return redirect()->route('investments.index')
                ->with('error', 'Failed to delete investment: ' . $e->getMessage());
        }
    }
}