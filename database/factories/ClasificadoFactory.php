<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Plan;
use App\Models\Clasificado;
use App\Models\ClasificadoPhoto;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ClasificadoFactory extends Factory
{
    protected $model = Clasificado::class;

    public function definition(): array
    {
        $dateStart = $this->faker->dateTimeBetween('-1 month', 'now');
        $duration = $this->faker->numberBetween(7, 30);
        $dateEnd = (clone $dateStart)->modify("+{$duration} days");

        return [
            'user_id' => User::factory(),
            'title' => $this->faker->sentence(6),
            'description' => $this->faker->paragraph(5),
            'duration' => $duration,
            'ubication' => $this->faker->city(),
            'plan_id' => Plan::inRandomOrder()->first()->id ?? Plan::factory(),
            'slug' => Str::slug($this->faker->unique()->sentence(6)),
            'phone' => $this->faker->phoneNumber(),
            'social_links' => [
                'whatsapp' => $this->faker->phoneNumber(),
                'telegram' => $this->faker->userName(),
            ],
            'date_start' => $dateStart,
            'date_end' => $dateEnd,
            'state' => $this->faker->randomElement(['pending', 'approved', 'rejected']),
            'waiting_for_payment' => $this->faker->boolean(),
        ];
    }

    // Estado aprobado
    public function approved()
    {
        return $this->state(fn () => [
            'state' => 'approved',
            'date_start' => now(),
            'date_end' => now()->addDays(30),
        ]);
    }

    // Agregar fotos automáticamente después de crear
    public function configure()
    {
        return $this->afterCreating(function (Clasificado $clasificado) {
            // Generar entre 1 y 3 fotos por clasificado
            $count = rand(1, 3);

            for ($i = 0; $i < $count; $i++) {
                ClasificadoPhoto::create([
                    'clasificado_id' => $clasificado->id,
                    'path' => 'clasificados/' . $this->faker->image('storage/app/public/clasificados', 640, 480, null, false),
                    'is_main' => $i === 0, // la primera será la principal
                ]);
            }
        });
    }
}
