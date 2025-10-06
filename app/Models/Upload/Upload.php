<?php

namespace App\Models\Upload;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Upload extends Model
{
    use HasFactory;

    protected $table = 'uploads';

    protected $fillable=[
        'channel_id', 
        'from_user', 
        'to_user', 
        'content_id',
        'file_name',
        'file_path',
        'url',
        'upload_type',
        'upload_sort', 
        'date',
        'time',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'from_user');
    }
}
