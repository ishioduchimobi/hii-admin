<?php

namespace App\Models\Business;

use App\Models\Business\Business;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessSubscriptionEnd extends Model
{
    use HasFactory;

    protected $table = 'business_subscription_ends';

    protected $fillable = [
        'user_id',
        'wallet_id',
        'admin_id',
        'business_id',
        'business_subscription_id',
        'end_by',
        'status',
        'time',
        'date',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function subscription()
    {
        return $this->belongsTo(BusinessSubscription::class, 'business_subscription_id');
    }
}
