<?php

namespace Database\Factories;

use App\Models\MouvementStock;
use App\Models\Produit;
use App\Models\Categorie;
use App\Models\Depot;
use Illuminate\Database\Eloquent\Factories\Factory;

class MouvementStockFactory extends Factory
{
    protected $model = MouvementStock::class;

    public function definition()
    {
        return [
            'type_mouvement_stock' => $this->faker->randomElement(['entree', 'sortie', 'transfert']),
            'quantite' => $this->faker->numberBetween(1, 100),
            'date_mouv' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'id_categorie' => Categorie::factory(),
            'id_produit' => Produit::factory(),
            'id_depot' => Depot::factory(),
        ];
    }
}
