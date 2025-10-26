<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Plan::create([
            'name' => 'Gratis',
            'limit_words' => 100,
            'number_of_ads' => 3,
            'price' => 0.00,
            'duration' => 30,
            'is_active' => true,
        ]);

        Plan::create([
            'name' => 'Premium',
            'limit_words' => 100,
            'price' => 25.00,
            'duration' => 60,
            'is_active' => false,
        ]);

        Plan::create([
            'name' => 'Destacado',
            'limit_words' => 100,
            'price' => 50.00,
            'duration' => 90,
            'is_active' => false,
        ]);
    }
}
