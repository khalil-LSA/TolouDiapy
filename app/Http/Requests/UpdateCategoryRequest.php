<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // On utilise 'nom_categorie' pour coller au diagramme
            'nom_categorie' => 'required|string|max:255|unique:categories,nom_categorie',
        ];
    }

    public function messages(): array
    {
        return [
            'nom_categorie.required' => 'Le nom de la catégorie est requis.',
            'nom_categorie.string'   => 'Le nom de la catégorie doit être une chaîne de caractères.',
            'nom_categorie.max'      => 'Le nom ne peut pas dépasser 255 caractères.',
            'nom_categorie.unique'   => 'Une catégorie avec ce nom existe déjà.',
        ];
    }
}
