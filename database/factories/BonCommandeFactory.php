<?php

namespace Database\Factories;

use App\Models\Fournisseur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BonCommande>
 */
class BonCommandeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'reference' => 'BC-' . strtoupper($this->faker->unique()->bothify('??###')),
            'id_fournisseur' => Fournisseur::factory(),
            'date_commande' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'statut' => $this->faker->randomElement(['en_attente', 'approuve', 'recu_partiel', 'recu_total', 'annule']),
            'total_ht' => 0,
            'total_tva' => 0,
            'total_ttc' => 0,
            'notes' => $this->faker->sentence,
        ];
    }
}
