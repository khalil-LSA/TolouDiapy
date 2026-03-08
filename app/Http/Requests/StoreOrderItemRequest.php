<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
   public function rules(): array
{
    return [
        'commande_id' => 'required|exists:commandes,id',
        'produit_id' => 'required|exists:produits,id',
        'quantite' => 'required|integer|min:1',
        'prix_unitaire' => 'required|numeric|min:0',
    ];
}
}
