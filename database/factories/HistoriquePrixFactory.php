<?php

namespace Database\Factories;

use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HistoriquePrix>
 */
class HistoriquePrixFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $prixAchat = $this->faker->numberBetween(1000, 50000);
        return [
            'id_produit' => Produit::factory(),
            'prix_achat' => $prixAchat,
            'prix_vente' => $prixAchat * 1.2, // 20% margin
            'date_debut' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'date_fin' => null,
        ];
    }
}
