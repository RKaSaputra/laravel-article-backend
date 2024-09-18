<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;

class Category extends Model
{
    public $timestamps = false;

    protected $collection = 'categories';

    protected $fillable = [
        'name',
        'slug',
    ];

    // public function articles()
    // {
    //     return $this->hasMany(Article::class, 'category_id');
    // }
}
