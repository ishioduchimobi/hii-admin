<?php

namespace App\Models\Software;

use App\Models\Business\Business;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class SubscriptionFeature extends Model
{
    protected $table = 'subscription_features';

    protected $fillable = [
        'channel_id',
        'admin_id',
        'subscription_id',
        'name',
        'description',
        'date',
        'time',
        'status',
    ];

    public function subscriptions()
    {
        return $this->belongsTo(Subscription::class,'subscription_id','id');
    }

}
