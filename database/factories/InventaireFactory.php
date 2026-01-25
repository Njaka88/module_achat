<?php

namespace Database\Factories;

use App\Models\Inventaire;
use App\Models\Depot;
use Illuminate\Database\Eloquent\Factories\Factory;

class InventaireFactory extends Factory
{
    protected $model = Inventaire::class;

    public function definition()
    {
        return [
            'reference' => 'INV-' . $this->faker->unique()->numerify('#####'),
            'id_depot' => Depot::factory(),
            'date_inventaire' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'statut' => $this->faker->randomElement(['brouillon', 'valide', 'annule']),
            'notes' => $this->faker->sentence(),
        ];
    }
}
