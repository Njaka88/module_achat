<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'mode_paiement' => $this->faker->randomElement(['cash', 'mobile_money', 'carte']),
            'total' => 0, // Will be updated after creating details
            'date_vente' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'id_client' => User::factory(),
        ];
    }
}
