<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvestmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'customer' => [
                'id' => $this->customer->id,
                'name' => $this->customer->name,
                'email' => $this->customer->email,
            ],
            'equity' => [
                'id' => $this->equity->id,
                'symbol' => $this->equity->symbol,
                'company_name' => $this->equity->company_name,
            ],
            'face_value' => (float) $this->face_value,
            'average_price' => (float) $this->average_price,
            'market_price' => (float) $this->market_price,
            'holding_value' => (float) $this->holding_value,
            'market_value' => (float) $this->market_value,
            'gain_loss' => (float) $this->gain_loss,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}