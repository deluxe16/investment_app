<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class InvestmentCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => InvestmentResource::collection($this->collection),
            'meta' => [
                'total' => $this->collection->count(),
            ],
        ];
    }
}