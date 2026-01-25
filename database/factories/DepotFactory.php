<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Depot>
 */
class DepotFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'nom' => 'Dépôt ' . $this->faker->city,
            'adresse' => $this->faker->address,
            'ville' => $this->faker->city,
            'principal' => false,
            'actif' => true,
        ];
    }
}
