<?php

namespace Database\Factories;

use App\Models\Virement;
use App\Models\Depot;
use Illuminate\Database\Eloquent\Factories\Factory;

class VirementFactory extends Factory
{
    protected $model = Virement::class;

    public function definition()
    {
        return [
            'reference' => 'VIR-' . $this->faker->unique()->numerify('#####'),
            'id_depot_depart' => Depot::factory(),
            'id_depot_arrivee' => Depot::factory(),
            'date_virement' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'statut' => $this->faker->randomElement(['en_attente', 'complete', 'annule']),
            'notes' => $this->faker->sentence(),
        ];
    }
}
