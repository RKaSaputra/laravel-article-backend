<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\HasMany;

class Comment extends Model
{
    protected $collection = 'comments';

    protected $fillable = [
        'article_id',
        'user_id',
        'content',
        'replies',
    ];

    protected $attributes = [
        'replies' => [],
    ];

    public function replies(): HasMany
    {
        return $this->hasMany(Reply::class, 'comment_id');
    }
}
