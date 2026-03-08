<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommandeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
   public function rules(): array
{
    return [
        'nom_client' => 'required|string|max:255',
        'telephone' => 'required|string|min:9',
        'adresse' => 'required|string',
        'statut' => 'required|in:en_attente,payé,livré,annulé',
    ];
}

public function messages(): array
{
    return [
        'nom_client.required' => 'Le nom du client est obligatoire.',
        'telephone.min' => 'Le numéro de téléphone doit contenir au moins 9 chiffres.',
        'statut.in' => 'Le statut choisi est invalide.',
    ];
}
}
