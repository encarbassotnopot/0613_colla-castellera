<?php

namespace Database\Factories;

use App\Models\Castell;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Castell>
 */
class CastellFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => $this->faker->words(1, true),
            'pisos' => $this->faker->numberBetween(3, 10),
        ];
    }
}
