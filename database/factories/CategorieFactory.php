<?php

namespace Database\Factories;

use App\Models\Categorie;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategorieFactory extends Factory
{
    protected $model = Categorie::class;

    public function definition(): array
    {

    $categories = ['Élevage', 'Agriculture', 'Maraîchage', 'Aviculture', 'Pisciculture', 'Matériel'];

    return [
        // Retire ->unique() ici si tu veux créer plus de catégories que de noms dispos
        'nom_categorie' => fake()->randomElement($categories),
        'etat' => 'Actif',
    ];
}
    }

