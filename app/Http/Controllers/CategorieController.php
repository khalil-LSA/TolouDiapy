<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategorieController extends Controller
{
    /**
     * Liste des catégories
     */
    public function index()
    {
        $categories = Categorie::withCount('produits')->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Enregistrer une nouvelle catégorie
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_categorie' => 'required|string|max:255|unique:categories,nom_categorie',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'etat' => 'nullable|string|in:actif,inactif',
        ], [
            'nom_categorie.required' => 'Le nom de la catégorie est obligatoire.',
            'nom_categorie.unique' => 'Cette catégorie existe déjà.',
            'image.image' => 'Le fichier doit être une image.',
            'image.max' => 'L\'image ne doit pas dépasser 2 Mo.',
        ]);

        // Gestion de l'upload d'image
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('categories', 'public');
        }

        $validated['etat'] = $validated['etat'] ?? 'actif';

        Categorie::create($validated);

        return redirect()->route('categories.index')->with('success', 'Catégorie créée avec succès !');
    }

    /**
     * Formulaire de modification
     */
    public function edit(Categorie $category)
    {
        return view('admin.categories.edit', ['categorie' => $category]);
    }

    /**
     * Mettre à jour une catégorie
     */
    public function update(Request $request, Categorie $category)
    {
        $validated = $request->validate([
            'nom_categorie' => 'required|string|max:255|unique:categories,nom_categorie,' . $category->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'etat' => 'nullable|string|in:actif,inactif',
        ], [
            'nom_categorie.required' => 'Le nom de la catégorie est obligatoire.',
            'nom_categorie.unique' => 'Cette catégorie existe déjà.',
        ]);

        // Gestion de l'upload d'image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $validated['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Catégorie mise à jour !');
    }

    /**
     * Supprimer une catégorie
     */
    public function destroy(Categorie $category)
    {
        // Vérifier si la catégorie a des produits
        if ($category->produits()->count() > 0) {
            return redirect()->route('categories.index')->with('error', 'Impossible de supprimer cette catégorie car elle contient des produits.');
        }

        // Supprimer l'image
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Catégorie supprimée !');
    }
}
