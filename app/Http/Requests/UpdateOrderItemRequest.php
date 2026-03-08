<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function rules(): array
{
    return [
        'quantite' => 'sometimes|required|integer|min:1',
        'prix_unitaire' => 'sometimes|required|numeric|min:0',
    ];
}
}
