<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommandeController extends Controller
{
    /**
     * Liste des commandes pour l'admin ou l'utilisateur connecté
     */
    public function index()
    {
        // Si c'est un admin, il voit tout. Si c'est un client, il ne voit que les siennes.
        $query = Commande::with('user');

        if (Auth::user()->profil !== 'Admin') {
            $query->where('user_id', Auth::id());
        }

        $commandes = $query->latest()->get();
        return view('pages.commandes.index', compact('commandes'));
    }

    /**
     * Affiche les détails d'une commande (avec ses lignes de produits)
     */
    public function show(Commande $commande)
    {
        // Sécurité : Un client ne peut pas voir la commande d'un autre
        if (Auth::user()->profil !== 'Admin' && $commande->user_id !== Auth::id()) {
            abort(403);
        }

        $commande->load('lignes.produit');
        return view('pages.commandes.details', compact('commande'));
    }

    /**
     * Met à jour le statut d'une commande (ex: En cours -> Livrée)
     */
    public function update(Request $request, Commande $commande)
    {
        $data = $request->validate([
            'etat_commande' => 'required|in:En attente,En cours,Livrée,Annulée'
        ]);

        $commande->update($data);

        return redirect()->back()->with('success', 'Statut de la commande mis à jour.');
    }
}
