<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;
use MongoDB\Laravel\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory;
    
    protected $collection = 'users';
    
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'permission',
    ];
}
