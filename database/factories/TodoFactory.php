<?php

namespace Database\Factories;

use App\Models\Todo;
use Illuminate\Database\Eloquent\Factories\Factory;

class TodoFactory extends Factory
{
    protected $model = Todo::class;

    public function definition()
    {
        return [
            'title' => $this->faker->sentence(rand(3, 8)),
            'description' => $this->faker->optional(0.7)->paragraph(),
            'completed' => $this->faker->boolean(30),
            'priority' => $this->faker->randomElement(['low', 'medium', 'high']),
            'created_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }

    public function completed()
    {
        return $this->state(function (array $attributes) {
            return [
                'completed' => true,
            ];
        });
    }

    public function highPriority()
    {
        return $this->state(function (array $attributes) {
            return [
                'priority' => 'high',
            ];
        });
    }
}
