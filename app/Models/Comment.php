<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comment extends Model
{
    protected $collection = 'comments';

    protected $fillable = [
        'user_id',
        'content',
        'replies',
    ];

    protected $casts = [
        'replies' => 'array',
    ];

    // public function replies(): HasMany
    // {
    //     return $this->hasMany(Comment::class, 'parent_id');
    // }
}
