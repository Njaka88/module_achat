<?php

namespace Database\Factories;

use App\Models\BonCommande;
use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DetailsBonCommande>
 */
class DetailsBonCommandeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $quantite = $this->faker->numberBetween(10, 100);
        $prixUnitaireHt = $this->faker->numberBetween(1000, 50000);

        return [
            'id_bc' => BonCommande::factory(),
            'id_produit' => Produit::factory(),
            'quantite_commandee' => $quantite,
            'quantite_recue' => $this->faker->numberBetween(0, $quantite),
            'prix_unitaire_ht' => $prixUnitaireHt,
            'total_ligne_ht' => $quantite * $prixUnitaireHt,
        ];
    }
}
