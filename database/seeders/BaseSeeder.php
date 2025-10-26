<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Plan;
use App\Models\User;

class BaseSeeder extends Seeder
{
    public function run()
    {
        // Usuarios de prueba
        //User::factory()->count(30)->create();

        // Categorías
        //Category::factory()->count(12)->create();

        // Planes
        //Plan::factory()->count(3)->create();
    }
}
