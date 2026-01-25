<?php

namespace Database\Factories;

use App\Models\DetailsVirement;
use App\Models\Virement;
use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;

class DetailsVirementFactory extends Factory
{
    protected $model = DetailsVirement::class;

    public function definition()
    {
        return [
            'id_virement' => Virement::factory(),
            'id_produit' => Produit::factory(),
            'quantite' => $this->faker->numberBetween(1, 50),
        ];
    }
}
