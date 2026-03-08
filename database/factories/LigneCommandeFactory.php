<?php

namespace Database\Factories;

use App\Models\Produit;
use App\Models\Commande;
use Illuminate\Database\Eloquent\Factories\Factory;

class LigneCommandeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'quantite' => fake()->numberBetween(1, 10),
            'prix_au_moment_achat' => fake()->numberBetween(1500, 35000),
            'produit_id' => Produit::factory(),
            'commande_id' => Commande::factory(),
        ];
    }
}
