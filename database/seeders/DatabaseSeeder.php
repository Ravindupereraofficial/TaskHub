<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user1 = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        $user2 = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password123'),
        ]);

        $user3 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => bcrypt('password123'),
        ]);

        \App\Models\Task::create([
            'title' => 'Complete Laravel Project',
            'description' => 'Finish the task manager application with all CRUD operations',
            'status' => 'pending',
            'user_id' => $user1->id,
        ]);

        \App\Models\Task::create([
            'title' => 'Review Authentication',
            'description' => 'Test user registration and login functionality',
            'status' => 'done',
            'user_id' => $user1->id,
        ]);

        \App\Models\Task::create([
            'title' => 'Update Documentation',
            'description' => 'Write comprehensive README file',
            'status' => 'pending',
            'user_id' => $user1->id,
        ]);
    }
}
