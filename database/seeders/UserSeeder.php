<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create();

        User::factory()->adminEditor()->create([
            'name' => 'Admin Editor',
            'email' => 'editor@example.com',
        ]);

        User::factory()->adminJournalist()->create([
            'name' => 'Admin Journalist',
            'email' => 'journalist@example.com',
        ]);
    }
}
