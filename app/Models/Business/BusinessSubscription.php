<?php

namespace App\Models\Business;

use App\Models\Business\Business;
use App\Models\Software\Subscription;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessSubscription extends Model
{
    use HasFactory;

    protected $table = 'business_subscriptions';

    protected $fillable = [
        'user_id',
        'wallet_id',
        'business_id',
        'subscription_id',
        'start_date',
        'end_date',
        'online_status',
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
        return $this->belongsTo(Subscription::class, 'subscription_id');
    }
}
