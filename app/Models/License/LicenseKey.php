<?php

namespace App\Models\License;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LicenseKey extends Model
{
    use HasFactory;

    protected $table = 'license_keys';

    protected $fillable = [
        'user_id',
        'wallet_id',
        'subscription_id',
        // 'license',
        // 'number',
        'status',
        'date',
        'time',
    ];
}
