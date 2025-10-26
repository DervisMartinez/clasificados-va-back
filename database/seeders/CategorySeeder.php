<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ["name" => 'Comunidad', "is_system" => 1, "slug" => Str::slug('Comunidad')],
            ["name" => 'Inmuebles', "is_system" => 1, "slug" => Str::slug('Inmuebles')],
            ["name" => 'Vehículos', "is_system" => 1, "slug" => Str::slug('Vehículos')],
            ["name" => 'Empleo', "is_system" => 1, "slug" => Str::slug('Empleo')],
            ["name" => 'Deportes', "is_system" => 1, "slug" => Str::slug('Deportes')],
        ];
        \App\Models\Category::insert($categories);
    }
}
