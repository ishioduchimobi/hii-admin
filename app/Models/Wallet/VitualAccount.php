<?php

namespace App\Models\Wallet;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
/**
 * `id`, `user_id`, `wallet_id`, `provider_id`, `bank_name`, `bank_code`, `account_name`, `account_number`, `provider`,`gateway_msg`, `status`, `date`, `time`, `deleted_at`, `updated_at`, `created_at` FROM `vitual_accounts`
 */

class VitualAccount extends Model
{
    use HasFactory;

    protected $fillable=[
        'user_id',
        'wallet_id',
        'provider_id',
        'account_number',
        'account_name',
        'bank_name',
        'bank_code',
        'provider',
        'gateway_msg',
        'type',
        'status',
        'date',
        'time',
    ];
    
    protected $table = 'vitual_accounts';
}
