<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'related_user_id',
        'type',
        'action',
        'description',
        'properties',
        'ip_address',
        'user_agent',
        'device',
        'browser',
        'platform'
    ];

    protected $casts = [
        'properties' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the user who performed the activity
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the related user (if any)
     */
    public function relatedUser()
    {
        return $this->belongsTo(User::class, 'related_user_id');
    }

    /**
     * Scope for activities by type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope for recent activities
     */
    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Get formatted created at
     */
    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Get icon based on activity type
     */
    public function getIconAttribute()
    {
        return match($this->type) {
            'login' => 'bi-box-arrow-in-right',
            'logout' => 'bi-box-arrow-left',
            'order_placed' => 'bi-cart-plus',
            'order_cancelled' => 'bi-x-circle',
            'order_filled' => 'bi-check-circle',
            'investment' => 'bi-cash-stack',
            'kyc_upload' => 'bi-shield-check',
            'kyc_approved' => 'bi-shield-check',
            'profile_update' => 'bi-pencil',
            default => 'bi-activity'
        };
    }

    /**
     * Get color based on activity type
     */
    public function getColorAttribute()
    {
        return match($this->type) {
            'login', 'logout' => 'info',
            'order_placed' => 'primary',
            'order_cancelled' => 'danger',
            'order_filled' => 'success',
            'investment' => 'success',
            'kyc_upload' => 'warning',
            'kyc_approved' => 'success',
            default => 'secondary'
        };
    }
}