<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Provider\Base;
use App\Models\Clasificado;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            PlanSeeder::class,
            //BaseSeeder::class,
            //ClasificadoSeeder::class,
        ]);
    }
}
