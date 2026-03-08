<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    protected $table = 'commandes';

    protected $fillable = [
        'date_commande',
        'statut',
        'montant_total',
        'user_id',
    ];

    /* Une commande est passée par un client (User) */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /* Une commande contient plusieurs lignes de détails */
    public function lignes()
    {
        return $this->hasMany(LigneCommande::class, 'commande_id');
    }
}
