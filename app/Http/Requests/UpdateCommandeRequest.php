<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCommandeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
   public function rules(): array
{
    return [
        'nom_client' => 'sometimes|required|string|max:255',
        'telephone' => 'sometimes|required|string|min:9',
        'adresse' => 'sometimes|required|string',
        'statut' => 'sometimes|required|in:en_attente,payé,livré,annulé',
    ];
}
}
