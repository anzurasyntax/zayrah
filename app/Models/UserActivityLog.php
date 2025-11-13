<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'visitor_id',
        'ip_address',
        'user_agent',
        'page',
        'action',
        'time_spent',
        'latitude',
        'longitude',
        'city',
        'country',
        'metadata',
    ];


    protected $casts = [
        'metadata' => 'array',
    ];
}
