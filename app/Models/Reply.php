<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;

class Reply extends Model
{
    protected $collection = 'replies';

    protected $fillable = [
        'comment_id',
        'user_id',
        'content',
    ];
}
