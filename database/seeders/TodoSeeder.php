<?php

namespace Database\Seeders;

use App\Models\Todo;
use Illuminate\Database\Seeder;

class TodoSeeder extends Seeder
{
    public function run()
    {
        // Create sample todos
        Todo::factory()->count(15)->create();

        // Create some completed high priority tasks
        Todo::factory()->count(5)->completed()->highPriority()->create();

        // Create some specific example todos
        Todo::create([
            'title' => 'Setup Laravel Todo Application',
            'description' => 'Complete the setup of a modern todo application using Laravel with all features',
            'priority' => 'high',
            'completed' => true,
        ]);

        Todo::create([
            'title' => 'Add user authentication',
            'description' => 'Implement user registration, login, and todo ownership',
            'priority' => 'medium',
            'completed' => false,
        ]);

        Todo::create([
            'title' => 'Deploy to production',
            'description' => 'Deploy the application to a production server',
            'priority' => 'low',
            'completed' => false,
        ]);
    }
}
