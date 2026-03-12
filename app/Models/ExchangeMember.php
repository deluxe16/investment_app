<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExchangeMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_code',
        'name',
        'exchange_name',
        'member_type',
        'status',
        'supported_segments',
        'api_config',
        'contact_person',
        'contact_email',
        'contact_phone',
    ];

    protected $casts = [
        'supported_segments' => 'array',
        'api_config' => 'array',
    ];
}