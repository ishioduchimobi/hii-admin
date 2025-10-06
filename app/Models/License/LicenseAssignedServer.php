<?php

namespace App\Models\License;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LicenseAssignedServer extends Model
{
    use HasFactory;

    protected $table = 'license_assigned_servers';

    protected $fillable = [
        'license_id',
        'number',
        'activator',
        'active',
        'status',
        'date',
        'time',
    ];
}
