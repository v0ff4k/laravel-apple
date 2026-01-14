<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Apple;

class AppleFactory extends Factory
{
    protected $model = Apple::class;

    public function definition()
    {
        return [
            'color' => $this->faker->randomElement(['red', 'green', 'yellow']),
            'created_at_timestamp' => now()->subHours(mt_rand(0, 24))->timestamp,
            'fell_at_timestamp' => null,
            'eaten_percent' => 0.0,
        ];
    }
}
