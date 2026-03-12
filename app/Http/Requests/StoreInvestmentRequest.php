<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInvestmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => 'required|exists:customers,id',
            'equity_id' => 'required|exists:equities,id',
            'face_value' => 'required|numeric|min:0',
            'average_price' => 'required|numeric|min:0',
            'market_price' => 'required|numeric|min:0',
        ];
    }
}