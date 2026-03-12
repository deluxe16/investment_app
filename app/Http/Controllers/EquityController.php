<?php

namespace App\Http\Controllers;

use App\Models\Equity;
use Illuminate\Http\Request;
use App\Http\Requests\StoreEquityRequest;
use App\Http\Requests\UpdateEquityRequest;
use App\Http\Resources\EquityResource;
use App\Http\Resources\EquityCollection;

class EquityController extends Controller
{
    public function index(Request $request)
    {
        $query = Equity::query();
        
        $equities = $query->paginate($request->get('per_page', 15));
        
        return new EquityCollection($equities);
    }

    public function store(StoreEquityRequest $request)
    {
        $equity = Equity::create($request->validated());
        
        return new EquityResource($equity);
    }

    public function show(Equity $equity)
    {
        return new EquityResource($equity);
    }

    public function update(UpdateEquityRequest $request, Equity $equity)
    {
        $equity->update($request->validated());
        
        return new EquityResource($equity);
    }

    public function destroy(Equity $equity)
    {
        $equity->delete();
        
        return response()->json(['message' => 'Equity deleted successfully']);
    }
}