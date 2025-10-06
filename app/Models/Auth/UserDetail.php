<?php

namespace App\Models\Auth;

use Illuminate\Database\Eloquent\Model;

class UserDetail extends Model
{
    protected $fillable = [
        'user_id',
        'country_id',
        'state_id',
        'city_id',
        'date_of_birth',
        'date',
        'time',
        'status',
    ];
}
