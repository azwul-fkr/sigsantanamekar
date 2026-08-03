<?php

namespace Database\Factories;

use App\Models\Hamlet;
use App\Models\Village;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Hamlet>
 */
class HamletFactory extends Factory
{
    public function definition(): array
    {
        return [
            'village_id' => Village::factory(),
            'hamlet_name' => fake()->randomElement([
                'Dusun Cikahuripan', 'Dusun Panetean', 'Dusun Santana',
                'Dusun Mekar', 'Dusun Lebakwangi', 'Dusun Suka Maju',
            ]),
            'head_name' => fake()->name('male'),
            'area_km2' => fake()->randomFloat(2, 0.5, 4.0),
            'population' => fake()->numberBetween(400, 1800),
            'description' => fake()->paragraph(),
        ];
    }
}
