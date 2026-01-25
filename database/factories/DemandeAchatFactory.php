<?php

namespace Database\Factories;

use App\Models\DemandeAchat;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DemandeAchatFactory extends Factory
{
    protected $model = DemandeAchat::class;

    public function definition()
    {
        return [
            'reference' => 'DA-' . $this->faker->unique()->numerify('#####'),
            'id_demandeur' => User::factory(),
            'date_demande' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'statut' => $this->faker->randomElement(['brouillon', 'en_attente', 'approuve', 'rejete', 'transforme']),
            'notes' => $this->faker->sentence(),
        ];
    }
}
