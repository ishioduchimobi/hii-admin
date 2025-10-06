<?php

namespace App\Models\Business;

use App\Models\Business\Business;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessUpdateLog extends Model
{
    use HasFactory;

    protected $table = 'business_update_logs';

    protected $fillable = [
        'business_id',
        'user_id',
        'channel_id',
        'wallet_id',
        'profile_upload_id',
        'industry_id',
        'name',
        'email',
        'phone_number',
        'description',
        'address',
        'date',
        'time',
        'status',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
