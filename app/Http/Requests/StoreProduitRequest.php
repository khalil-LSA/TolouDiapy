<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProduitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

   public function rules(): array
{
    return [
        'nom_produit' => 'required|string|max:255|unique:produits,nom_produit',
        'description' => 'nullable|string',
        'categorie_id' => 'required|exists:categories,id',
        'prix_unitaire' => 'required|numeric|min:0',
        'stock_disponible' => 'required|integer|min:0',
        'statut' => 'nullable|string|in:disponible,en_rupture',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ];
}

public function messages(): array
{
    return [
        'nom_produit.required' => 'Le nom du produit est requis.',
        'nom_produit.unique' => 'Ce produit existe déjà dans votre inventaire.',
        'categorie_id.exists' => 'La catégorie sélectionnée est invalide.',
        'prix_unitaire.min' => 'Le prix ne peut pas être négatif.',
    ];
}
}
