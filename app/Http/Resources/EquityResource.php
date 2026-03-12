<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EquityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'symbol' => $this->symbol,
            'company_name' => $this->company_name,
            'sector' => $this->sector,
            'current_market_price' => (float) $this->current_market_price,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}