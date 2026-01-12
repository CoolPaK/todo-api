<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        Task::create([
            'title' => 'Complete Laravel API',
            'description' => 'Build a REST API for task management',
            'status' => 'in_progress'
        ]);

        Task::create([
            'title' => 'Write documentation',
            'description' => 'Document the API endpoints',
            'status' => 'pending'
        ]);

        Task::create([
            'title' => 'Test API endpoints',
            'description' => 'Test all CRUD operations',
            'status' => 'completed'
        ]);
    }
}