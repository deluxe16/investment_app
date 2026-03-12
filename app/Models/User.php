<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'user_type',
        'status',
        'parent_id',
        'phone',
        'address',
        'kyc_status',
        'kyc_documents',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'kyc_documents' => 'array',
    ];

    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(User::class, 'parent_id');
    }

    public function broker()
    {
        return $this->hasOne(Broker::class);
    }

    public function subBroker()
    {
        return $this->hasOne(SubBroker::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function isBroker()
    {
        return $this->user_type === 'broker';
    }

    public function isSubBroker()
    {
        return $this->user_type === 'sub_broker';
    }

    public function isCustomer()
    {
        return $this->user_type === 'customer';
    }

    public function isAdmin()
    {
        return $this->user_type === 'admin';
    }

    public function investments()
{
    return $this->hasMany(Investment::class, 'customer_id');
}

// Also add this to help with the dashboard
public function getIsCustomerAttribute()
{
    return $this->user_type === 'customer';
}

}