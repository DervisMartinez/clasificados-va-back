<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => bcrypt('password'), // puedes cambiarlo
            'phone_number' => $this->faker->unique()->phoneNumber(),
            'document' => $this->faker->unique()->numerify('########'), // 8 dígitos
            'document_type' => $this->faker->randomElement(['V', 'E', 'G', 'J']),
            'birth_date' => $this->faker->date(),
            'gender' => $this->faker->randomElement(['M', 'F', 'O']),
            'ubication' => [
                'country' => $this->faker->country(),
                'state' => $this->faker->state(),
                'city' => $this->faker->city(),
                'address' => $this->faker->address(),
            ],
            'social_links' => [
                'tiktok'    => 'https://www.tiktok.com/@' . $this->faker->userName(),
                'facebook'  => 'https://facebook.com/' . $this->faker->userName(),
                'instagram' => 'https://instagram.com/' . $this->faker->userName(),
            ],
            'receive_newsletter' => $this->faker->boolean(),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
