<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class PanierController extends Controller
{
    /**
     * Affiche le contenu du panier
     */
    public function index()
    {
        $panier = session()->get('panier', []);
        $total = 0;
        
        foreach ($panier as $item) {
            $total += $item['prix'] * $item['quantite'];
        }
        
        return view('pages.vitrine.panier', compact('panier', 'total'));
    }

    /**
     * Ajoute un produit au panier (AJAX)
     */
    public function store(Request $request, Produit $produit)
    {
        $panier = session()->get('panier', []);
        $quantite = $request->input('quantite', 1);

        // Si le produit est déjà là, on augmente la quantité
        if(isset($panier[$produit->id])) {
            $panier[$produit->id]['quantite'] += $quantite;
        } else {
            $panier[$produit->id] = [
                "nom" => $produit->nom_produit,
                "quantite" => $quantite,
                "prix" => $produit->prix_unitaire,
                "image" => $produit->image
            ];
        }

        session()->put('panier', $panier);
        
        // Calcul du nombre total d'articles
        $count = array_sum(array_column($panier, 'quantite'));
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Produit ajouté au panier !',
                'count' => $count,
                'panier' => $panier
            ]);
        }
        
        return redirect()->back()->with('success', 'Produit ajouté au panier !');
    }

    /**
     * Met à jour la quantité d'un produit
     */
    public function update(Request $request, $id)
    {
        $panier = session()->get('panier', []);
        $quantite = $request->input('quantite', 1);
        
        if(isset($panier[$id])) {
            if ($quantite > 0) {
                $panier[$id]['quantite'] = $quantite;
            } else {
                unset($panier[$id]);
            }
            session()->put('panier', $panier);
        }
        
        $total = 0;
        foreach ($panier as $item) {
            $total += $item['prix'] * $item['quantite'];
        }
        
        $count = array_sum(array_column($panier, 'quantite'));
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'count' => $count,
                'total' => $total,
                'panier' => $panier
            ]);
        }
        
        return redirect()->back()->with('success', 'Panier mis à jour.');
    }

    /**
     * Retire un élément du panier
     */
    public function destroy(Request $request, $id)
    {
        $panier = session()->get('panier', []);
        
        if(isset($panier[$id])) {
            unset($panier[$id]);
            session()->put('panier', $panier);
        }
        
        $total = 0;
        foreach ($panier as $item) {
            $total += $item['prix'] * $item['quantite'];
        }
        
        $count = array_sum(array_column($panier, 'quantite'));
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Produit retiré.',
                'count' => $count,
                'total' => $total
            ]);
        }
        
        return redirect()->back()->with('success', 'Produit retiré.');
    }

    /**
     * Vide tout le panier
     */
    public function clear(Request $request)
    {
        session()->forget('panier');
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Panier vidé.',
                'count' => 0
            ]);
        }
        
        return redirect()->back()->with('success', 'Panier vidé.');
    }

    /**
     * Retourne le nombre d'articles dans le panier (AJAX)
     */
    public function count()
    {
        $panier = session()->get('panier', []);
        $count = array_sum(array_column($panier, 'quantite'));
        
        return response()->json(['count' => $count]);
    }
}
