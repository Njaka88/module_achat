<?php

namespace Database\Factories;

use App\Models\Produit;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DetailsVente>
 */
class DetailsVenteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $quantite = $this->faker->numberBetween(1, 10);
        $prixUnitaire = $this->faker->numberBetween(1000, 100000);
        
        return [
            'id_produit' => Produit::factory(),
            'id_ticket' => Ticket::factory(),
            'quantite' => $quantite,
            'qte' => $quantite,
            'prix_unitaire' => $prixUnitaire,
            'total_ligne' => $quantite * $prixUnitaire,
            'prix_revient' => $prixUnitaire * 0.8,
        ];
    }
}
