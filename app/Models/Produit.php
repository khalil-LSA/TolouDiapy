<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;

    protected $table = 'produits';

    protected $fillable = [
        'nom_produit',
        'description',
        'image',
        'prix_unitaire',
        'stock_disponible',
        'statut',
        'categorie_id',
    ];

    /* Un produit appartient à une seule catégorie */
    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }
}
