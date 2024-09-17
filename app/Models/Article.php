<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\HasMany;

class Article extends Model
{
    protected $collection = 'articles';

    protected $fillable = [
        'title',
        'content',
        'author_id',
        'status',
        'tags',
        'category_id',
        'likes',
        'comments',
    ];

    protected $casts = [
        // 'comments' => 'array',
    ];

    protected $attributes = [
        'likes' => 0,
        'comments' => [],
    ];

    // public function category() 
    // {
    //     return $this->belongsTo(Category::class, 'category_id');
    // }

    // public function author()
    // {
    //     return $this->belongsTo(User::class, 'author_id');
    // }

    // public function getStatusAttriibute($value)
    // {
    //     return ucfirst($value);
    // }


    public function likes()
    {
        return $this->hasMany(Like::class, 'article_id');
    }
}
