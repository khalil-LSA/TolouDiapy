<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Categorie;
use App\Http\Requests\StoreProduitRequest;
use App\Http\Requests\UpdateProduitRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProduitController extends Controller
{
    /**
     * VITRINE : Affiche la page d'accueil CLIENT
     * Route: GET / (name: vitrine)
     */
    public function vitrine()
    {
        $categories = Categorie::all();
        // On récupère les produits avec leur catégorie pour éviter les requêtes inutiles
        $produits = Produit::with('categorie')->latest()->take(12)->get();

        // Cible le fichier resources/views/welcome.blade.php
        return view('welcome', compact('categories', 'produits'));
    }

    /**
     * ADMIN : Liste des produits pour le tableau de bord
     * Route: GET /admin/produits (name: produits.index)
     */
    public function index()
    {
        $produits = Produit::with('categorie')->paginate(10);

        // Vérifie que ton fichier est bien dans resources/views/admin/produits/index.blade.php
        return view('admin.produits.index', compact('produits'));
    }

    /**
     * ADMIN : Formulaire d'ajout
     */
    public function create()
    {
        $categories = Categorie::all();
        return view('admin.produits.create', compact('categories'));
    }

    /**
     * ADMIN : Enregistrement
     */
    public function store(StoreProduitRequest $request)
    {
        $data = $request->validated();

        // Gestion de l'upload d'image
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('produits', 'public');
        }

        // On crée le produit avec les données validées
        Produit::create($data);

        return redirect()->route('produits.index')->with('success', 'Produit créé avec succès !');
    }

    /**
     * ADMIN : Formulaire de modification
     */
    public function edit(Produit $produit)
    {
        $categories = Categorie::all();
        // Passe 'produit' au singulier car c'est une seule instance injectée par Laravel
        return view('admin.produits.edit', compact('produit', 'categories'));
    }

    /**
     * ADMIN : Mise à jour
     */
    public function update(UpdateProduitRequest $request, Produit $produit)
    {
        $data = $request->validated();

        // Gestion de l'upload d'image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($produit->image) {
                Storage::disk('public')->delete($produit->image);
            }
            $data['image'] = $request->file('image')->store('produits', 'public');
        }

        $produit->update($data);

        return redirect()->route('produits.index')->with('success', 'Produit actualisé !');
    }

    /**
     * ADMIN : Suppression
     */
    public function destroy(Produit $produit)
    {
        // Supprimer l'image si elle existe
        if ($produit->image) {
            Storage::disk('public')->delete($produit->image);
        }
        
        $produit->delete();
        return redirect()->route('produits.index')->with('success', 'Produit supprimé !');
    }

    /**
     * VITRINE : Page Agriculture (légumes, fruits, épices)
     */
    public function agriculture()
    {
        // Catégories agriculture : Légumes, Fruits, Épices
        $categoriesAgri = Categorie::whereIn('nom_categorie', [
            'Légumes Frais', 
            'Fruits de Saison', 
            'Épices & Aromates'
        ])->get();
        
        $legumes = Produit::where('categorie_id', 5)->get(); // Légumes Frais
        $fruits = Produit::where('categorie_id', 6)->get();  // Fruits de Saison
        $epices = Produit::where('categorie_id', 7)->get();  // Épices & Aromates

        return view('pages.vitrine.agriculture', compact('categoriesAgri', 'legumes', 'fruits', 'epices'));
    }

    /**
     * VITRINE : Page Élevage (bœuf, mouton, volailles, produits laitiers)
     */
    public function elevage()
    {
        // Catégories élevage : Bœuf, Mouton, Volailles, Produits Laitiers
        $categoriesElevage = Categorie::whereIn('nom_categorie', [
            'Élevage - Bœuf', 
            'Élevage - Mouton', 
            'Élevage - Volailles',
            'Produits Laitiers'
        ])->get();
        
        $boeuf = Produit::where('categorie_id', 1)->get();     // Bœuf
        $mouton = Produit::where('categorie_id', 2)->get();    // Mouton
        $volailles = Produit::where('categorie_id', 3)->get(); // Volailles
        $laitier = Produit::where('categorie_id', 4)->get();   // Produits Laitiers

        return view('pages.vitrine.elevage', compact('categoriesElevage', 'boeuf', 'mouton', 'volailles', 'laitier'));
    }

    /**
     * VITRINE : Page Boutique (tous les produits)
     */
    public function boutique(Request $request)
    {
        // Récupérer toutes les catégories pour le filtre
        $categories = Categorie::all();
        
        // Construire la requête avec filtres optionnels
        $query = Produit::with('categorie');
        
        // Filtre par catégorie si spécifié
        if ($request->has('categorie') && $request->categorie != '') {
            $query->where('categorie_id', $request->categorie);
        }
        
        // Filtre par recherche si spécifié
        if ($request->has('search') && $request->search != '') {
            $query->where('nom_produit', 'like', '%' . $request->search . '%');
        }
        
        // Tri
        $sort = $request->get('sort', 'recent');
        switch ($sort) {
            case 'prix_asc':
                $query->orderBy('prix_unitaire', 'asc');
                break;
            case 'prix_desc':
                $query->orderBy('prix_unitaire', 'desc');
                break;
            case 'nom':
                $query->orderBy('nom_produit', 'asc');
                break;
            default:
                $query->latest();
        }
        
        // Pagination
        $produits = $query->paginate(12)->withQueryString();
        
        return view('pages.vitrine.boutique', compact('categories', 'produits'));
    }
}
