<?php

namespace Database\Factories;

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
            'permission' => [
                'can_create_article' => false,
                'can_approve_article' => false,
            ],
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    public function adminEditor()
    {
        return $this->state([
            'role' => 'admin-editor',
            'permission' => [
                'can_create_article' => true,
                'can_approve_article' => true,
            ],
        ]);
    }

    public function adminJournalist()
    {
        return $this->state([
            'role' => 'admin-journalist',
            'permission' => [
                'can_create_article' => true,
                'can_approve_article' => false,
            ],
        ]);
    }
}
