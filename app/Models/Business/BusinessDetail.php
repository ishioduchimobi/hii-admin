<?php

namespace App\Models\Business;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessDetail extends Model
{
    use HasFactory;

    protected $table = 'business_details';

    protected $fillable = [
        'business_id',
        'channel_id',
        'user_id',
        'wallet_id',
        'country_id',
        'state_id',
        'city_id',
        'website',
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
