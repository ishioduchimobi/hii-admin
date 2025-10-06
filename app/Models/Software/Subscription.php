<?php

namespace App\Models\Software;

use App\Models\Business\Business;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $table = 'subscriptions';

    protected $fillable = [
        'channel_id',
        'admin_id',
        'software_id',
        'name',
        'description',
        'amount',
        'duration',
        'duration_type',
        'min_user',
        'max_user',
        'date',
        'time',
        'status',
    ];

    public function features()
    {
        return $this->hasMany(SubscriptionFeature::class, 'subscription_id', 'id');
    }
}
