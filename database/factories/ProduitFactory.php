<?php

namespace Database\Factories;

use App\Models\Categorie;
use App\Models\Taxe;
use App\Models\UniteMesure;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Produit>
 */
class ProduitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'nom' => $this->faker->unique()->words(3, true),
            'image' => null,
            'id_categorie' => Categorie::factory(),
            'id_unite' => UniteMesure::factory(),
            'id_taxe' => Taxe::factory(),
            'stock_actuel' => $this->faker->numberBetween(0, 100),
        ];
    }
}
