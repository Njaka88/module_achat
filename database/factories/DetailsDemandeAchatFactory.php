<?php

namespace Database\Factories;

use App\Models\DetailsDemandeAchat;
use App\Models\DemandeAchat;
use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;

class DetailsDemandeAchatFactory extends Factory
{
    protected $model = DetailsDemandeAchat::class;

    public function definition()
    {
        return [
            'id_da' => DemandeAchat::factory(),
            'id_produit' => Produit::factory(),
            'quantite' => $this->faker->numberBetween(1, 100),
        ];
    }
}
