<?php

namespace Database\Factories;

use App\Models\DetailsInventaire;
use App\Models\Inventaire;
use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;

class DetailsInventaireFactory extends Factory
{
    protected $model = DetailsInventaire::class;

    public function definition()
    {
        $theorique = $this->faker->numberBetween(0, 500);
        $reel = $this->faker->numberBetween(0, 500);
        return [
            'id_inventaire' => Inventaire::factory(),
            'id_produit' => Produit::factory(),
            'stock_theorique' => $theorique,
            'stock_reel' => $reel,
            'ecart' => $reel - $theorique,
        ];
    }
}
