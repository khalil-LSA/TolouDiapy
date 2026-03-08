<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use App\Models\Commande;
use App\Models\Categorie;
use App\Models\User;

class AdminController extends Controller
{
    /**
     * Affiche le dashboard avec les statistiques réelles.
     * Cette méthode correspond à la route : /dashboard
     */
    public function dashboard()
    {
        // 1. Statistiques générales
        $stats = [
            'total_ventes'   => Commande::where('etat_commande', 'Livrée')->sum('montant_total') ?? 0,
            'nb_commandes'   => Commande::count(),
            'nb_produits'    => Produit::count(),
            'nb_categories'  => Categorie::count(),
            'nb_clients'     => User::where('profil', 'Client')->count(),
            'stock_faible'   => Produit::where('stock_disponible', '<=', 5)->count(),
        ];

        // 2. Dernières commandes
        $dernieresCommandes = Commande::with('user')->latest()->take(5)->get();

        // 3. Tous les produits avec leurs catégories
        $produits = Produit::with('categorie')->latest()->take(10)->get();

        // 4. Toutes les catégories avec le nombre de produits
        $categories = Categorie::withCount('produits')->get();

        // 5. Produits en rupture ou stock faible
        $produitsStockFaible = Produit::where('stock_disponible', '<=', 5)->with('categorie')->get();

        return view('dashboard', compact('stats', 'dernieresCommandes', 'produits', 'categories', 'produitsStockFaible'));
    }
}
