<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => Hash::make('password'),
            'role' => 'user',
            'permission' => [],
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    public function adminEditor() {
        return $this->state(function (array $attributes){
            return [
                'role' => 'admin-editor',
                'permission' => json_encode([
                    'can_create_article' => true,
                    'can_approve_article' => true,
                ]),
            ];
        });
    }

    public function adminJournalist() {
        return [
            'role' => 'admin-journalist',
            'permission' => json_encode([
                'can_create_article' => true,
                'can_approve_article' => false,
            ]),
        ];
    }
}
