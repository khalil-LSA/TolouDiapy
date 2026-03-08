@extends('layouts.app')

@section('content')
<h2 class="text-xl font-bold mb-6">Catégories Agricoles</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach($categories as $categorie)
    <div class="bg-white p-6 shadow rounded-lg border-t-4 border-green-500">
        <h3 class="font-bold text-lg">{{ $categorie->nom_categorie }}</h3>
        <p class="text-gray-500">{{ $categorie->produits_count }} produits en stock</p>
    </div>
    @endforeach
</div>
@endsection
