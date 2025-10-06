<?php

namespace App\Models\Settings;

use Illuminate\Database\Eloquent\Model;

class Otp extends Model
{
    protected $table = 'otps';

    protected $fillable = [
        // 'channel_id',
        'user_id',
        'content_id',
        'type',
        'code',
        'date',
        'time',
        'used_date',
        'used_time',
        'status',
    ];
}
