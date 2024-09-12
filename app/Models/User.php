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
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'permission' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function isEditor()
    {
        return $this->role === 'admin-editor';
    }

    public function isJournalist()
    {
        return $this->role === 'admin-journalist';
    }

    public function canCreateArticle()
    {
        return in_array('can_create_article', $this->permission);
    }

    public function canApproveArticle()
    {
        return in_array('can_approve_article', $this->permission);
    }
}
