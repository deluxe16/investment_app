<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'broker_id',
        'sub_broker_id',
        'equity_id',
        'order_type',
        'transaction_type',
        'quantity',
        'price',
        'trigger_price',
        'price_type',
        'validity',
        'valid_until',
        'status',
        'filled_quantity',
        'pending_quantity',
        'average_fill_price',
        'total_value',
        'brokerage',
        'taxes',
        'total_amount',
        'exchange_order_id',
        'exchange_response',
        'rejection_reason',
        'sent_to_exchange_at',
        'filled_at',
        'cancelled_at',
        'cancelled_by',
        'cancellation_reason',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'valid_until' => 'date',
        'sent_to_exchange_at' => 'datetime',
        'filled_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'exchange_response' => 'array',
    ];

    const ORDER_TYPES = ['BUY', 'SELL'];
    const TRANSACTION_TYPES = ['REGULAR', 'MARGIN', 'INTRADAY'];
    const PRICE_TYPES = ['MARKET', 'LIMIT', 'STOP_LOSS', 'STOP_LOSS_LIMIT'];
    const VALIDITY_TYPES = ['DAY', 'IOC', 'GTC', 'GTD'];
    const STATUSES = [
        'PENDING',
        'SENT_TO_EXCHANGE',
        'PARTIALLY_FILLED',
        'FILLED',
        'CANCELLED',
        'REJECTED'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function broker()
    {
        return $this->belongsTo(Broker::class);
    }

    public function subBroker()
    {
        return $this->belongsTo(SubBroker::class);
    }

    public function equity()
    {
        return $this->belongsTo(Equity::class);
    }

    public function cancelledBy()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function trades()
    {
        return $this->hasMany(Trade::class);
    }

    public function logs()
    {
        return $this->hasMany(OrderLog::class);
    }

    public function calculateTotals()
    {
        $this->total_value = $this->filled_quantity * ($this->average_fill_price ?? $this->price ?? 0);
        
        // Calculate brokerage based on user type
        if ($this->broker) {
            $this->brokerage = $this->total_value * ($this->broker->commission_rate / 100);
        } elseif ($this->subBroker) {
            $this->brokerage = $this->total_value * ($this->subBroker->commission_rate / 100);
        }
        
        // Calculate taxes (example: GST, STT, etc.)
        $this->taxes = $this->total_value * 0.001; // 0.1% as example
        
        $this->total_amount = $this->total_value + $this->brokerage + $this->taxes;
        
        return $this;
    }

    public function canBeCancelled()
    {
        return in_array($this->status, ['PENDING', 'SENT_TO_EXCHANGE', 'PARTIALLY_FILLED']);
    }

    public function canBeModified()
    {
        return in_array($this->status, ['PENDING', 'SENT_TO_EXCHANGE']);
    }

    public function isFilled()
    {
        return $this->status === 'FILLED';
    }

    public function isPartiallyFilled()
    {
        return $this->status === 'PARTIALLY_FILLED';
    }
}