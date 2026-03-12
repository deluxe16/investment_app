<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trade extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'trade_number',
        'exchange_trade_id',
        'quantity',
        'price',
        'value',
        'brokerage',
        'taxes',
        'net_amount',
        'trade_time',
        'exchange_response',
        'settlement_status',
        'settled_at',
    ];

    protected $casts = [
        'trade_time' => 'datetime',
        'settled_at' => 'datetime',
        'exchange_response' => 'array',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function calculateNetAmount()
    {
        $this->value = $this->quantity * $this->price;
        $this->net_amount = $this->value - $this->brokerage - $this->taxes;
        
        return $this;
    }
}