<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule; // <--- TRÈS IMPORTANT : Ne pas oublier cet import

class UpdateProduitRequest extends FormRequest
{
    /**
     * Déterminer si l'utilisateur est autorisé à effectuer cette requête.
     */
    public function authorize(): bool
    {
        // On retourne true pour permettre la modification
        return true;
    }

    /**
     * Obtenir les règles de validation qui s'appliquent à la requête.
     */
    public function rules(): array
    {
        return [
            'nom_produit' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                // On ignore l'ID du produit actuel pour éviter l'erreur "déjà utilisé" lors d'une simple modif
                Rule::unique('produits', 'nom_produit')->ignore($this->route('produit')),
            ],
            'categorie_id'     => 'sometimes|required|exists:categories,id',
            'prix_unitaire'    => 'sometimes|required|numeric|min:0',
            'stock_disponible' => 'sometimes|required|integer|min:0',
            'description'      => 'nullable|string',
            'statut'           => 'sometimes|required|string|in:disponible,en_rupture',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    /**
     * Messages d'erreur personnalisés.
     */
    public function messages(): array
    {
        return [
            'nom_produit.unique'       => 'Ce nom de produit est déjà utilisé par un autre article.',
            'nom_produit.required'     => 'Le nom du produit est obligatoire.',
            'stock_disponible.integer' => 'Le stock doit être un nombre entier.',
            'prix_unitaire.min'        => 'Le prix ne peut pas être négatif.',
            'categorie_id.exists'      => 'La catégorie sélectionnée n\'existe pas.',
        ];
    }
}
