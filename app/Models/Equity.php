<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equity extends Model
{
    use HasFactory;

    protected $fillable = [
        'symbol', 'company_name', 'sector', 'current_market_price'
    ];

    public function investments()
    {
        return $this->hasMany(Investment::class);
    }
}