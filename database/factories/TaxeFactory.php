<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Taxe>
 */
class TaxeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $taxes = [
            ['nom' => 'TVA 20%', 'taux' => 20.00],
            ['nom' => 'TVA 5%', 'taux' => 5.00],
            ['nom' => 'Exonéré', 'taux' => 0.00],
        ];

        $taxe = $this->faker->randomElement($taxes);

        return [
            'nom' => $taxe['nom'],
            'taux' => $taxe['taux'],
            'actif' => true,
        ];
    }
}
