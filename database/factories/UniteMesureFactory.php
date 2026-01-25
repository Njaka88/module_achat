<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UniteMesure>
 */
class UniteMesureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $unites = [
            ['libelle' => 'Kilogramme', 'symbole' => 'kg'],
            ['libelle' => 'Gramme', 'symbole' => 'g'],
            ['libelle' => 'Litre', 'symbole' => 'L'],
            ['libelle' => 'Pièce', 'symbole' => 'pc'],
            ['libelle' => 'Mètre', 'symbole' => 'm'],
            ['libelle' => 'Boîte', 'symbole' => 'bt'],
            ['libelle' => 'Sac', 'symbole' => 'sac'],
        ];

        $unite = $this->faker->randomElement($unites);

        return [
            'libelle' => $unite['libelle'],
            'symbole' => $unite['symbole'],
        ];
    }
}
