<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Clasificado;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ClasificadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        //$this->call(CategorySeeder::class);

        /*
        Clasificado::create([
            'title' => 'Venta de Laptop Dell',
            'description' => 'Laptop Dell en excelente estado, ideal para trabajo y estudio.',
            'duration' => 30,
            'phone' => '04141234567',
            'state' => 'pending',
            'plan_id' => 1,
            'user_id' => 1,
        ])->categories()->sync([3]);;

        Clasificado::create([
            'title' => 'Venta de pelota de fútbol',
            'description' => 'Pelota de fútbol profesional, usada pero en buen estado.',
            'duration' => 30,
            'phone' => '04141234567',
            'state' => 'pending',
            'plan_id' => 2,
            'user_id' => 2,
        ])->categories()->sync([3]);


        Clasificado::create([
            'title' => 'Aquiler de apartamento en el centro',
            'description' => 'Apartamento céntrico, 2 habitaciones, 1 baño, amoblado.',
            'duration' => 30,
            'phone' => '04141234567',
            'state' => 'pending',
            'plan_id' => 3,
            'user_id' => 3
        ])->categories()->sync([3]);
        */


        // Crea X clasificados (ajusta según RAM)
         Clasificado::factory()
            ->count(50)
            ->create()
            ->each(function ($clasificado) {
                $categoryIds = Category::inRandomOrder()
                    ->take(rand(1, 3))
                    ->pluck('id');
                $clasificado->categories()->attach($categoryIds);
            });
        }
}
