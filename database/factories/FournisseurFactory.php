<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Fournisseur>
 */
class FournisseurFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'nom' => $this->faker->company,
            'email' => $this->faker->companyEmail,
            'telephone' => $this->faker->phoneNumber,
            'adresse' => $this->faker->address,
            'ville' => $this->faker->city,
            'pays' => 'Madagascar',
            'nif' => $this->faker->numerify('###########'),
            'stat' => $this->faker->numerify('#################'),
            'notes' => $this->faker->sentence,
            'actif' => true,
        ];
    }
}
