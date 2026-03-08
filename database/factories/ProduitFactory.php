<?php

namespace Database\Factories;

use App\Models\Produit;
use App\Models\Categorie;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProduitFactory extends Factory
{
    protected $model = Produit::class;

    public function definition(): array
    {
        $produits = ['Poulet de chair', 'clou de giroffle', 'Muscade', 'Tomates fraîches', 'Mil Souna', 'Maïs grain', 'Carton d’œufs'];

        return [
            'nom_produit' => fake()->randomElement($produits),
            'description' => fake()->paragraph(1),
            'prix_unitaire' => fake()->numberBetween(1500, 35000),
            'stock_disponible' => fake()->numberBetween(5, 100),
            'statut' => 'Disponible',
            'categorie_id' => Categorie::factory(),
        ];
    }
}
