<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TaskFlowSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@gmail.com'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('123456789'),
            ]
        );

        $project = Project::firstOrCreate(
            ['user_id' => $user->id, 'name' => 'Website Revamp'],
            ['description' => 'Project latihan TaskFlow.']
        );

        Task::firstOrCreate(
            ['user_id' => $user->id, 'title' => 'Membuat wireframe'],
            [
                'project_id' => $project->id,
                'status' => 'todo',
                'priority' => 'high',
            ]
        );
    }
}
