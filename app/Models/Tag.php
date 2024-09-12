<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Tag extends Model
{
    public $timestamps = false;

    protected $collection = 'tags';

    protected $fillable = [
        'name',
        'slug',
    ];

    // public function articles()
    // {
    //     return $this->belongsToMany(Article::class, 'article_tag', 'tag_id', 'article_id');
    // }
}
