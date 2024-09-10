<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use MongoDB\Laravel\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens;
    
    protected $collection = 'users';
    
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'permission',
        'created_at',
        'updated_at',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'permission' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $attributes = [
        'role' => 'guest',
        'permission' => [
            'can_create_article' => false,
            'can_approve_article' => false,
        ],
    ];
}
