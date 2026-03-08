@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-bold">Gestion des Produits</h2>
    <button class="bg-green-600 text-white px-4 py-2 rounded">Ajouter un produit</button>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="p-4 text-left">Nom</th>
                <th class="p-4 text-left">Catégorie</th>
                <th class="p-4 text-left">Prix (FCFA)</th>
                <th class="p-4 text-left">Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produits as $produit)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-4">{{ $produit->nom_produit }}</td>
                <td class="p-4 text-gray-600">{{ $produit->categorie->nom_categorie }}</td>
                <td class="p-4 font-bold">{{ number_format($produit->prix_unitaire, 0, ',', ' ') }}</td>
                <td class="p-4">
                    <span class="px-2 py-1 rounded {{ $produit->stock_disponible > 5 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $produit->stock_disponible }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
