<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'equity_id' => 'required|exists:equities,id',
            'order_type' => ['required', Rule::in(['BUY', 'SELL'])],
            'transaction_type' => ['required', Rule::in(['REGULAR', 'MARGIN', 'INTRADAY'])],
            'quantity' => 'required|numeric|min:1',
            'price' => 'required_if:price_type,LIMIT,STOP_LOSS_LIMIT|nullable|numeric|min:0.01',
            'trigger_price' => 'required_if:price_type,STOP_LOSS,STOP_LOSS_LIMIT|nullable|numeric|min:0.01',
            'price_type' => ['required', Rule::in(['MARKET', 'LIMIT', 'STOP_LOSS', 'STOP_LOSS_LIMIT'])],
            'validity' => ['required', Rule::in(['DAY', 'IOC', 'GTC', 'GTD'])],
            'valid_until' => 'required_if:validity,GTD|nullable|date|after:today',
        ];
    }
}