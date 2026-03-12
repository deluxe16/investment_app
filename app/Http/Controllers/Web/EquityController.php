<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Equity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class EquityController extends Controller
{
    private $apiUrl;

    public function __construct()
    {
        $this->apiUrl = env('APP_URL', 'http://localhost:8000') . '/api';
    }

    /**
     * Display a listing of equities.
     */
    public function index(Request $request)
    {
        // Option 1: Direct database access (recommended for now)
        $equities = Equity::orderBy('symbol')
            ->withCount('investments')
            ->paginate($request->get('per_page', 10));
        
        // Option 2: Using API (commented out)
        // $response = Http::get($this->apiUrl . '/equities', [
        //     'per_page' => $request->get('per_page', 10)
        // ]);
        // $equities = $response->successful() ? $response->json()['data'] ?? [] : [];

        return view('equities.index', compact('equities'));
    }

    /**
     * Show the form for creating a new equity.
     */
    public function create()
    {
        return view('equities.create');
    }

    /**
     * Store a newly created equity.
     */
    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'symbol' => 'required|string|max:10|unique:equities',
            'name' => 'required|string|max:255',
            'sector' => 'required|string|max:100',
            'current_market_price' => 'required|numeric|min:0',
            'description' => 'nullable|string'
        ]);

        try {
            // Option 1: Direct database save
            $equity = Equity::create($validated);
            
            // Option 2: Using API (commented out)
            // $response = Http::post($this->apiUrl . '/equities', $validated);
            // 
            // if (!$response->successful()) {
            //     return back()->withInput()
            //         ->withErrors($response->json()['errors'] ?? ['error' => 'Failed to create equity via API']);
            // }

            return redirect()->route('equities.index')
                ->with('success', 'Equity created successfully.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->withErrors(['error' => 'Failed to create equity: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified equity.
     */
    public function show($id)
    {
        try {
            // Option 1: Direct database access
            $equity = Equity::with(['investments.customer'])
                ->withCount('investments')
                ->findOrFail($id);
            
            // Calculate statistics
            $equity->total_investors = $equity->investments()
                ->distinct('customer_id')
                ->count('customer_id');
            
            $equity->total_invested = $equity->investments()
                ->sum(DB::raw('quantity * purchase_price'));
            
            $equity->total_shares = $equity->investments()
                ->sum('quantity');
            
            $equity->current_value = $equity->investments()
                ->sum(DB::raw('quantity * ' . $equity->current_market_price));
            
            $equity->total_gain_loss = $equity->current_value - $equity->total_invested;
            
            // Get investments for this equity
            $investments = $equity->investments()
                ->with('customer')
                ->orderBy('created_at', 'desc')
                ->paginate(20);
            
            // Option 2: Using API (commented out)
            // $response = Http::get($this->apiUrl . '/equities/' . $id);
            // 
            // if (!$response->successful()) {
            //     return redirect()->route('equities.index')
            //         ->with('error', 'Equity not found');
            // }
            // 
            // $equity = $response->json()['data'] ?? [];
            // 
            // // Get equity investments
            // $investmentsResponse = Http::get($this->apiUrl . '/investments', [
            //     'equity_id' => $id,
            //     'per_page' => 100
            // ]);
            // 
            // $investments = $investmentsResponse->successful() 
            //     ? ($investmentsResponse->json()['data'] ?? []) 
            //     : [];

            return view('equities.show', compact('equity', 'investments'));

        } catch (\Exception $e) {
            return redirect()->route('equities.index')
                ->with('error', 'Equity not found');
        }
    }

    /**
     * Show the form for editing the specified equity.
     */
    public function edit($id)
    {
        try {
            // Option 1: Direct database access
            $equity = Equity::findOrFail($id);
            
            // Option 2: Using API (commented out)
            // $response = Http::get($this->apiUrl . '/equities/' . $id);
            // 
            // if (!$response->successful()) {
            //     return redirect()->route('equities.index')
            //         ->with('error', 'Equity not found');
            // }
            // 
            // $equity = $response->json()['data'] ?? [];

            return view('equities.edit', compact('equity'));

        } catch (\Exception $e) {
            return redirect()->route('equities.index')
                ->with('error', 'Equity not found');
        }
    }

    /**
     * Update the specified equity.
     */
    public function update(Request $request, $id)
    {
        // Validate the request
        $validated = $request->validate([
            'symbol' => 'required|string|max:10|unique:equities,symbol,' . $id,
            'name' => 'required|string|max:255',
            'sector' => 'required|string|max:100',
            'current_market_price' => 'required|numeric|min:0',
            'description' => 'nullable|string'
        ]);

        try {
            // Option 1: Direct database update
            $equity = Equity::findOrFail($id);
            $equity->update($validated);
            
            // Option 2: Using API (commented out)
            // $response = Http::put($this->apiUrl . '/equities/' . $id, $validated);
            // 
            // if (!$response->successful()) {
            //     return back()->withInput()
            //         ->withErrors($response->json()['errors'] ?? ['error' => 'Failed to update equity via API']);
            // }

            return redirect()->route('equities.index')
                ->with('success', 'Equity updated successfully.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->withErrors(['error' => 'Failed to update equity: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified equity.
     */
    public function destroy($id)
    {
        try {
            // Option 1: Direct database delete
            $equity = Equity::findOrFail($id);
            
            // Check if equity has investments
            if ($equity->investments()->count() > 0) {
                return redirect()->route('equities.index')
                    ->with('error', 'Cannot delete equity with existing investments. Please delete all related investments first.');
            }
            
            $equity->delete();
            
            // Option 2: Using API (commented out)
            // $response = Http::delete($this->apiUrl . '/equities/' . $id);
            // 
            // if (!$response->successful()) {
            //     return redirect()->route('equities.index')
            //         ->with('error', 'Failed to delete equity via API');
            // }

            return redirect()->route('equities.index')
                ->with('success', 'Equity deleted successfully.');

        } catch (\Exception $e) {
            return redirect()->route('equities.index')
                ->with('error', 'Failed to delete equity: ' . $e->getMessage());
        }
    }

    /**
     * Display equities by sector.
     */
    public function bySector(Request $request)
    {
        $sector = $request->get('sector');
        
        $equities = Equity::when($sector, function ($query, $sector) {
                return $query->where('sector', $sector);
            })
            ->withCount('investments')
            ->orderBy('sector')
            ->orderBy('symbol')
            ->get()
            ->groupBy('sector');
        
        return view('equities.by_sector', compact('equities', 'sector'));
    }

    /**
     * Update market price for multiple equities.
     */
    public function bulkUpdatePrices(Request $request)
    {
        $request->validate([
            'updates' => 'required|array',
            'updates.*.id' => 'required|exists:equities,id',
            'updates.*.current_market_price' => 'required|numeric|min:0'
        ]);

        try {
            foreach ($request->updates as $update) {
                $equity = Equity::find($update['id']);
                $equity->update([
                    'current_market_price' => $update['current_market_price']
                ]);
            }

            return redirect()->route('equities.index')
                ->with('success', 'Equity prices updated successfully.');

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update prices: ' . $e->getMessage());
        }
    }
}