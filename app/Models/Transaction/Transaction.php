<?php

namespace App\Models\Transaction;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    /**
     * SELECT `id`, `channel_id`, `user_id`, `wallet_id`, `trans_to`, `from_user_id`, `content_id`, `number`, `amount`, `type`, `flag`, `comment`, `date`, `time`, `status`, `deleted_at`, `created_at`, `updated_at` FROM `transactions` WHERE 1
     */
    use HasFactory;
    
    protected $table = 'transactions';

    protected $fillable = [
        'channel_id',
        'user_id',
        'wallet_id',
        'trans_to',
        'from_user_id',
        'content_id',
        'number',
        'amount',
        'type',
        'flag',
        'comment',
        'date',
        'time',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
