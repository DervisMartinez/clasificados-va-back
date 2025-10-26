<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Plan;


class PlanFactory extends Factory
{
    protected $model = Plan::class;

     public function definition(): array
    {
        return [
            'features' => json_encode([
                'destacar' => $this->faker->boolean(),
                'soporte' => $this->faker->randomElement(['Básico', 'Premium', 'VIP']),
                'visibilidad' => $this->faker->randomElement(['Normal', 'Alta', 'Máxima']),
            ]),
            'limit_words' => $this->faker->numberBetween(50, 300),
            'number_of_ads' => $this->faker->numberBetween(1, 10),
            'name' => $this->faker->unique()->words(2, true), // Ej: "Plan Básico"
            'price' => $this->faker->randomFloat(2, 0, 500), // de 0 a 500
            'duration' => $this->faker->numberBetween(7, 90), // duración en días
            'is_active' => $this->faker->boolean(80), // 80% de probabilidad de true
        ];
    }
}

