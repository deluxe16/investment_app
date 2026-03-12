<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInvestmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => 'sometimes|exists:customers,id',
            'equity_id' => 'sometimes|exists:equities,id',
            'face_value' => 'sometimes|numeric|min:0',
            'average_price' => 'sometimes|numeric|min:0',
            'market_price' => 'sometimes|numeric|min:0',
        ];
    }
}