<?php

namespace Database\Factories;

use App\Models\Commande;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommandeFactory extends Factory
{
    protected $model = Commande::class;

    public function definition(): array
    {
        return [
            'date_commande' => now(),
            'montant_total' => fake()->numberBetween(10000, 200000),
            'etat_commande' => fake()->randomElement(['En attente', 'En cours', 'Livrée']),
            'user_id' => User::factory(),
        ];
    }
}
