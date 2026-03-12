<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Broker extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'broker_code',
        'company_name',
        'registration_number',
        'license_number',
        'license_expiry',
        'commission_rate',
        'deposit_required',
        'current_deposit',
        'total_turnover',
        'max_sub_brokers',
        'exchange_memberships',
        'contact_person',
        'contact_email',
        'contact_phone',
        'office_address',
        'website',
        'bank_details',
        'status',
        'rejection_reason',
        'approved_at',
        'approved_by',
    ];

    protected $casts = [
        'license_expiry' => 'date',
        'approved_at' => 'datetime',
        'exchange_memberships' => 'array',
        'bank_details' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function subBrokers()
    {
        return $this->hasMany(SubBroker::class);
    }

    public function customers()
    {
        return $this->hasManyThrough(User::class, SubBroker::class, 'broker_id', 'parent_id', 'id', 'user_id')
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

    public function canAddSubBroker()
    {
        return $this->subBrokers()->count() < $this->max_sub_brokers;
    }
}