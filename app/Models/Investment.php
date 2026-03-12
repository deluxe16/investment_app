<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Investment extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id', 
        'equity_id', 
        'face_value', 
        'average_price', 
        'market_price', 
        'holding_value', 
        'market_value', 
        'gain_loss',
        'purchase_date', // Add this if it exists in your database
        'notes' // Add this if it exists in your database
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'purchase_date' => 'date', // This ensures purchase_date is always a Carbon instance
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'face_value' => 'decimal:2',
        'average_price' => 'decimal:2',
        'market_price' => 'decimal:2',
        'holding_value' => 'decimal:2',
        'market_value' => 'decimal:2',
        'gain_loss' => 'decimal:2',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'purchase_date',
        'created_at',
        'updated_at'
    ];

    protected static function booted()
    {
        static::saving(function ($investment) {
            $investment->calculateValues();
        });

        // Optional: Set default purchase_date if not provided
        static::creating(function ($investment) {
            if (empty($investment->purchase_date)) {
                $investment->purchase_date = now();
            }
        });
    }

    /**
     * Calculate holding value, market value, and gain/loss
     */
    public function calculateValues()
    {
        $this->holding_value = $this->face_value * $this->average_price;
        $this->market_value = $this->face_value * $this->market_price;
        $this->gain_loss = $this->market_value - $this->holding_value;
    }

    /**
     * Get purchase date formatted
     */
    public function getFormattedPurchaseDateAttribute()
    {
        return $this->purchase_date ? $this->purchase_date->format('F d, Y') : 'N/A';
    }

    /**
     * Get purchase date for forms (Y-m-d format)
     */
    public function getPurchaseDateForInputAttribute()
    {
        return $this->purchase_date ? $this->purchase_date->format('Y-m-d') : now()->format('Y-m-d');
    }

    /**
     * Get performance percentage
     */
    public function getPerformancePercentageAttribute()
    {
        if ($this->holding_value > 0) {
            return round(($this->gain_loss / $this->holding_value) * 100, 2);
        }
        return 0;
    }

    /**
     * Scope a query to filter by date range
     */
    public function scopePurchaseDateBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('purchase_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to filter by gain/loss type
     */
    public function scopeGainLossType($query, $type)
    {
        if ($type === 'positive') {
            return $query->where('gain_loss', '>', 0);
        } elseif ($type === 'negative') {
            return $query->where('gain_loss', '<', 0);
        }
        return $query;
    }

    /**
     * Get the customer that owns this investment
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the equity that this investment belongs to
     */
    public function equity()
    {
        return $this->belongsTo(Equity::class);
    }

    /**
     * Check if investment is profitable
     */
    public function getIsProfitableAttribute()
    {
        return $this->gain_loss > 0;
    }

    /**
     * Get the gain/loss class for styling
     */
    public function getGainLossClassAttribute()
    {
        return $this->gain_loss >= 0 ? 'text-success' : 'text-danger';
    }
}