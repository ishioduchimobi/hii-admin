<?php

namespace App\Models\Business;

use App\Models\Settings\Industry;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    use HasFactory;

    protected $table = 'business';

    protected $fillable = [
        'channel_id',
        'user_id',
        'wallet_id',
        'profile_upload_id',
        'industry_id',
        'username',
        'name',
        'description',
        'phone_number',
        'email',
        'address',
        'date',
        'time',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class,'user_id','id');
    }

    public function industry()
    {
        return $this->belongsTo(Industry::class, 'industry_id');
    }
}
