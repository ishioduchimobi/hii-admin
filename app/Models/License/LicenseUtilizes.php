<?php

namespace App\Models\License;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LicenseUtilizes extends Model
{
    use HasFactory;

    protected $table = 'license_utilizes';

    protected $fillable = [
        'license_assigned_id',
        'server',
        'active',
        'status',
        'date',
        'time',
    ];
}
