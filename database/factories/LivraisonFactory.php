<?php

namespace Database\Factories;

use App\Models\Livraison;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LivraisonFactory extends Factory
{
    protected $model = Livraison::class;

    public function definition()
    {
        return [
            'id_ticket' => Ticket::factory(),
            'adresse_livraison' => $this->faker->address(),
            'statut_livraison' => $this->faker->randomElement(['en_attente', 'en_cours', 'livre', 'annule']),
            'date_livraison_prevue' => $this->faker->dateTimeBetween('now', '+1 week'),
            'date_livraison_reelle' => $this->faker->optional(0.7)->dateTimeBetween('-1 week', 'now'),
            'livreur_id' => User::factory(),
            'notes' => $this->faker->sentence(),
        ];
    }
}
