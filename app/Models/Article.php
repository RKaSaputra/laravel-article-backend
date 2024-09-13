<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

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
        'comments' => 'array',
    ];

    protected $attributes = [
        'likes' => 0,   
        'comments' => '[]',
    ];

    public function toArray()
    {
        $array = parent::toArray();

        // Custom ordering of fields
        return [
            'title' => $array['title'],
            'content' => $array['content'],
            'author_id' => $array['author_id'],
            'status' => $array['status'],
            'tags' => $array['tags'],
            'category_id' => $array['category_id'],
            'likes' => $array['likes'],
            'comments' => $array['comments'],
            'created_at' => $array['created_at'],
            'updated_at' => $array['updated_at'],
        ];
    }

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

    // public function comments(): HasMany
    // {
    //     return $this->hasMany(Comment::class, 'article_id');
    // }
}
