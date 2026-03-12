<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubBroker extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'broker_id',
        'sub_broker_code',
        'name',
        'commission_rate',
        'deposit_required',
        'current_deposit',
        'total_turnover',
        'max_customers',
        'contact_person',
        'contact_email',
        'contact_phone',
        'office_address',
        'bank_details',
        'status',
        'rejection_reason',
        'approved_at',
        'approved_by',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'bank_details' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function broker()
    {
        return $this->belongsTo(Broker::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function customers()
    {
        return $this->hasMany(User::class, 'parent_id', 'user_id')
            ->where('users.user_type', 'customer');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function getAvailableDepositAttribute()
    {
        return $this->current_deposit;
    }

    public function canAddCustomer()
    {
        return $this->customers()->count() < $this->max_customers;
    }
}