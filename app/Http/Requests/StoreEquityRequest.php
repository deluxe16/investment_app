<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEquityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'symbol' => 'required|string|max:10|unique:equities,symbol',
            'company_name' => 'required|string|max:255',
            'sector' => 'nullable|string|max:100',
            'current_market_price' => 'required|numeric|min:0',
        ];
    }
}