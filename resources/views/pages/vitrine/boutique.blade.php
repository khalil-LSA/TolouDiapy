@extends('layouts.app')

@section('title', 'Boutique - Tolou Diapy')

@section('content')
<!-- Hero Section - Style Accueil -->
<section class="relative min-h-[70vh] flex items-center overflow-hidden">
    {{-- Background Image with Overlay --}}
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=2000" 
             class="w-full h-full object-cover scale-105" 
             alt="Marché de produits frais">
        {{-- Gradient Overlay --}}
        <div class="absolute inset-0 bg-gradient-to-r from-primary/90 via-primary/60 to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-primary/30 via-transparent to-transparent"></div>
    </div>

    {{-- Decorative Elements --}}
    <div class="absolute top-20 right-20 w-72 h-72 bg-accent/20 rounded-full blur-3xl animate-float hidden lg:block"></div>
    <div class="absolute bottom-20 left-10 w-48 h-48 bg-white/10 rounded-full blur-2xl"></div>

    {{-- Content Container --}}
    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            {{-- Left Content --}}
            <div class="text-white max-w-xl" data-aos="fade-up" data-aos-duration="800">
                {{-- Badge --}}
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full border border-white/20 mb-8">
                    <span class="w-2 h-2 bg-accent rounded-full animate-pulse"></span>
                    <span class="text-sm font-medium tracking-wide">{{ $produits->total() }} produits disponibles</span>
                </div>

                {{-- Heading --}}
                <h1 class="font-serif text-5xl md:text-6xl lg:text-7xl leading-[1.1] mb-6">
                    Notre
                    <span class="block text-accent italic">Boutique</span>
                </h1>

                {{-- Description --}}
                <p class="text-lg text-white/80 leading-relaxed mb-10 max-w-md">
                    Découvrez notre sélection de produits frais du terroir sénégalais. Viandes, légumes, fruits et épices livrés directement chez vous.
                </p>

                {{-- CTA Buttons --}}
                <div class="flex flex-wrap gap-4">
                    <a href="#produits" 
                       class="group inline-flex items-center gap-3 bg-accent hover:bg-accent-dark text-white px-8 py-4 rounded-2xl font-medium transition-all duration-300 shadow-lg hover:shadow-xl btn-shine">
                        <span>Voir les produits</span>
                        <i class="fa-solid fa-arrow-down group-hover:translate-y-1 transition-transform"></i>
                    </a>
                    <a href="https://wa.me/221708249559?text=Bonjour%20Tolou%20Diapy,%20je%20souhaite%20commander" 
                       target="_blank"
                       class="inline-flex items-center gap-3 bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white px-8 py-4 rounded-2xl font-medium border border-white/20 transition-all duration-300">
                        <i class="fa-brands fa-whatsapp text-xl"></i>
                        <span>Commander via WhatsApp</span>
                    </a>
                </div>

                {{-- Trust Badges --}}
                <div class="flex items-center gap-6 mt-12 pt-8 border-t border-white/10">
                    <div class="text-center">
                        <span class="block text-3xl font-serif font-bold text-accent">{{ $categories->count() }}</span>
                        <span class="text-xs text-white/60 uppercase tracking-wider">Catégories</span>
                    </div>
                    <div class="w-px h-12 bg-white/20"></div>
                    <div class="text-center">
                        <span class="block text-3xl font-serif font-bold text-accent">100%</span>
                        <span class="text-xs text-white/60 uppercase tracking-wider">Produits Locaux</span>
                    </div>
                    <div class="w-px h-12 bg-white/20"></div>
                    <div class="text-center">
                        <span class="block text-3xl font-serif font-bold text-accent">24h</span>
                        <span class="text-xs text-white/60 uppercase tracking-wider">Livraison Dakar</span>
                    </div>
                </div>
            </div>

            {{-- Right Content - Floating Card --}}
            <div class="hidden lg:block relative" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                <div class="relative">
                    {{-- Main Card --}}
                    <div class="bg-white/95 backdrop-blur-xl rounded-3xl p-8 shadow-2xl max-w-sm ml-auto animate-float">
                        <div class="flex items-start gap-4 mb-6">
                            <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-store text-2xl text-primary"></i>
                            </div>
                            <div>
                                <h3 class="font-serif text-xl text-primary mb-1">Nos Garanties</h3>
                                <p class="text-sm text-gray-500">Pour une expérience d'achat sereine</p>
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="flex items-center gap-3 p-3 bg-sand rounded-xl">
                                <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-truck-fast text-primary text-sm"></i>
                                </div>
                                <div>
                                    <span class="block text-sm font-medium text-gray-800">Livraison Rapide</span>
                                    <span class="text-xs text-gray-500">Partout à Dakar en 24h</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 p-3 bg-sand rounded-xl">
                                <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-shield-check text-primary text-sm"></i>
                                </div>
                                <div>
                                    <span class="block text-sm font-medium text-gray-800">Fraîcheur Garantie</span>
                                    <span class="text-xs text-gray-500">Produits du jour</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 p-3 bg-sand rounded-xl">
                                <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-credit-card text-primary text-sm"></i>
                                </div>
                                <div>
                                    <span class="block text-sm font-medium text-gray-800">Paiement à la Livraison</span>
                                    <span class="text-xs text-gray-500">Cash ou mobile money</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 p-3 bg-sand rounded-xl">
                                <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                    <i class="fa-brands fa-whatsapp text-primary text-sm"></i>
                                </div>
                                <div>
                                    <span class="block text-sm font-medium text-gray-800">Support WhatsApp</span>
                                    <span class="text-xs text-gray-500">Réponse rapide 7j/7</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Floating Badge --}}
                    <div class="absolute -top-6 -left-6 bg-accent text-white p-4 rounded-2xl shadow-xl">
                        <div class="text-center">
                            <span class="block text-2xl font-serif font-bold">-20%</span>
                            <span class="text-[10px] uppercase tracking-wider opacity-80">1ère commande</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Scroll Indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 text-white/50 animate-bounce hidden md:block">
        <a href="#produits" class="flex flex-col items-center gap-2">
            <span class="text-xs uppercase tracking-widest">Explorer</span>
            <i class="fa-solid fa-chevron-down"></i>
        </a>
    </div>
</section>

<!-- Filtres et Produits -->
<section id="produits" class="py-8 bg-sand">
    <div class="container mx-auto px-4">
        
        <!-- Barre de filtres améliorée -->
        <div class="bg-white rounded-3xl shadow-xl shadow-primary/5 p-6 md:p-8 mb-10 border border-gray-100" data-aos="fade-up">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center">
                    <i class="fas fa-sliders-h text-primary"></i>
                </div>
                <h2 class="font-cormorant text-2xl font-bold text-gray-800">Filtrer les produits</h2>
            </div>
            
            <form method="GET" action="{{ route('boutique') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                
                <!-- Recherche -->
                <div class="lg:col-span-2">
                    <label class="block text-sm font-semibold text-gray-600 mb-2">
                        <i class="fas fa-search mr-1 text-primary/60"></i> Rechercher
                    </label>
                    <div class="relative">
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Que recherchez-vous ?"
                               class="w-full pl-12 pr-4 py-4 bg-sand border-2 border-transparent rounded-2xl focus:ring-0 focus:border-primary/30 focus:bg-white transition-all text-gray-700 placeholder-gray-400">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Filtre Catégorie -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-2">
                        <i class="fas fa-tags mr-1 text-primary/60"></i> Catégorie
                    </label>
                    <div class="relative">
                        <select name="categorie" 
                                class="w-full px-4 py-4 bg-sand border-2 border-transparent rounded-2xl focus:ring-0 focus:border-primary/30 focus:bg-white transition-all appearance-none cursor-pointer text-gray-700">
                            <option value="">Toutes</option>
                            @foreach($categories as $categorie)
                                <option value="{{ $categorie->id }}" {{ request('categorie') == $categorie->id ? 'selected' : '' }}>
                                    {{ $categorie->nom_categorie }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                    </div>
                </div>
                
                <!-- Tri -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-2">
                        <i class="fas fa-sort mr-1 text-primary/60"></i> Trier par
                    </label>
                    <div class="relative">
                        <select name="sort" 
                                class="w-full px-4 py-4 bg-sand border-2 border-transparent rounded-2xl focus:ring-0 focus:border-primary/30 focus:bg-white transition-all appearance-none cursor-pointer text-gray-700">
                            <option value="recent" {{ request('sort') == 'recent' ? 'selected' : '' }}>Plus récents</option>
                            <option value="prix_asc" {{ request('sort') == 'prix_asc' ? 'selected' : '' }}>Prix ↑</option>
                            <option value="prix_desc" {{ request('sort') == 'prix_desc' ? 'selected' : '' }}>Prix ↓</option>
                            <option value="nom" {{ request('sort') == 'nom' ? 'selected' : '' }}>Nom A-Z</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                    </div>
                </div>
                
                <!-- Boutons -->
                <div class="flex gap-3">
                    <button type="submit" 
                            class="flex-1 px-6 py-4 bg-gradient-to-r from-primary to-green-700 text-white rounded-2xl hover:shadow-lg hover:shadow-primary/25 transition-all font-semibold">
                        <i class="fas fa-search mr-2"></i>Rechercher
                    </button>
                    <a href="{{ route('boutique') }}" 
                       class="px-4 py-4 bg-gray-100 text-gray-500 rounded-2xl hover:bg-gray-200 transition-all"
                       title="Réinitialiser">
                        <i class="fas fa-redo"></i>
                    </a>
                </div>
            </form>
        </div>
        
        <!-- Nombre de résultats avec design amélioré -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8" data-aos="fade-up">
            <div class="flex items-center gap-3">
                <div class="w-2 h-8 bg-accent rounded-full"></div>
                <div>
                    <span class="text-2xl font-bold text-gray-800">{{ $produits->total() }}</span>
                    <span class="text-gray-500 ml-1">produit(s)</span>
                    @if(request('categorie'))
                        @php $selectedCat = $categories->firstWhere('id', request('categorie')); @endphp
                        @if($selectedCat)
                            <span class="ml-2 px-3 py-1 bg-primary/10 text-primary text-sm font-medium rounded-full">
                                {{ $selectedCat->nom_categorie }}
                            </span>
                        @endif
                    @endif
                </div>
            </div>
            
            @if(request('search') || request('categorie'))
                <a href="{{ route('boutique') }}" class="text-sm text-primary hover:text-accent transition-colors">
                    <i class="fas fa-times-circle mr-1"></i>Effacer les filtres
                </a>
            @endif
        </div>
        
        <!-- Grille de produits -->
        @if($produits->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 lg:gap-8">
                @foreach($produits as $produit)
                    <div class="group bg-white rounded-3xl shadow-lg shadow-gray-200/50 overflow-hidden hover:shadow-2xl hover:shadow-primary/10 transition-all duration-500 transform hover:-translate-y-2" 
                         data-aos="fade-up" 
                         data-aos-delay="{{ ($loop->index % 4) * 100 }}">
                        
                        <!-- Image Container -->
                        <div class="relative h-56 overflow-hidden bg-gradient-to-br from-sand to-cream">
                            @if($produit->image)
                                <img src="{{ asset('storage/' . $produit->image) }}" 
                                     alt="{{ $produit->nom_produit }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <div class="text-center">
                                        <i class="fas fa-image text-5xl text-primary/20 mb-2"></i>
                                        <p class="text-xs text-gray-400">Image à venir</p>
                                    </div>
                                </div>
                            @endif
                            
                            <!-- Gradient overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            
                            <!-- Badge catégorie -->
                            <div class="absolute top-4 left-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/95 backdrop-blur-sm text-primary text-xs font-semibold rounded-full shadow-sm">
                                    <span class="w-1.5 h-1.5 bg-accent rounded-full"></span>
                                    {{ Str::limit($produit->categorie->nom_categorie ?? 'Produit', 15) }}
                                </span>
                            </div>
                            
                            <!-- Badge stock -->
                            @if($produit->stock_disponible < 10)
                                <div class="absolute top-4 right-4">
                                    <span class="px-2 py-1 bg-red-500 text-white text-xs font-medium rounded-full animate-pulse">
                                        Stock limité
                                    </span>
                                </div>
                            @endif
                            
                            <!-- Quick action button -->
                            <button onclick="ajouterAuPanier({{ $produit->id }})"
                                    class="absolute bottom-4 right-4 w-12 h-12 bg-white text-primary rounded-2xl shadow-lg flex items-center justify-center opacity-0 group-hover:opacity-100 transform translate-y-4 group-hover:translate-y-0 transition-all duration-300 hover:bg-primary hover:text-white hover:scale-110">
                                <i class="fas fa-cart-plus text-lg"></i>
                            </button>
                        </div>
                        
                        <!-- Contenu -->
                        <div class="p-5">
                            <h3 class="font-cormorant text-xl font-bold text-gray-800 mb-2 line-clamp-1 group-hover:text-primary transition-colors">
                                {{ $produit->nom_produit }}
                            </h3>
                            
                            @if($produit->description)
                                <p class="text-sm text-gray-500 mb-4 line-clamp-2 leading-relaxed">
                                    {{ $produit->description }}
                                </p>
                            @endif
                            
                            <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                                <div class="flex items-baseline gap-1">
                                    <span class="text-lg font-bold text-primary">{{ number_format($produit->prix_unitaire, 0, ',', ' ') }}</span>
                                    <span class="text-xs text-gray-400">FCFA</span>
                                </div>
                                
                                <button onclick="ajouterAuPanier({{ $produit->id }})"
                                        class="flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-xl font-medium hover:bg-primary-light transition-all text-sm">
                                    <i class="fas fa-plus"></i>
                                    <span class="hidden sm:inline">Ajouter</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="mt-12 flex justify-center">
                {{ $produits->links() }}
            </div>
        @else
            <!-- État vide amélioré -->
            <div class="text-center py-20" data-aos="fade-up">
                <div class="relative w-32 h-32 mx-auto mb-8">
                    <div class="absolute inset-0 bg-primary/5 rounded-full animate-ping"></div>
                    <div class="relative w-32 h-32 bg-gradient-to-br from-primary/10 to-accent/10 rounded-full flex items-center justify-center">
                        <i class="fas fa-search text-5xl text-primary/40"></i>
                    </div>
                </div>
                <h3 class="text-3xl font-cormorant font-bold text-gray-700 mb-3">Aucun produit trouvé</h3>
                <p class="text-gray-500 mb-8 max-w-md mx-auto">Nous n'avons pas trouvé de produits correspondant à votre recherche. Essayez avec d'autres critères.</p>
                <a href="{{ route('boutique') }}" 
                   class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-primary to-green-700 text-white rounded-2xl hover:shadow-xl hover:shadow-primary/25 transition-all font-semibold">
                    <i class="fas fa-th-large mr-2"></i>Voir tous les produits
                </a>
            </div>
        @endif
    </div>
</section>

<!-- Section Catégories avec nouveau design -->
<section class="py-16 bg-white relative overflow-hidden">
    <!-- Décor -->
    <div class="absolute top-0 right-0 w-72 h-72 bg-accent/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-primary/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="inline-block px-4 py-2 bg-accent/10 text-accent text-sm font-semibold rounded-full mb-4">
                <i class="fas fa-th-large mr-2"></i>Nos Rayons
            </span>
            <h2 class="font-cormorant text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                Parcourir par <span class="text-primary">Catégorie</span>
            </h2>
            <p class="text-gray-500 max-w-xl mx-auto">Explorez nos différentes catégories de produits frais</p>
        </div>
        
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-7 gap-4 md:gap-6">
            @foreach($categories as $cat)
                <a href="{{ route('boutique', ['categorie' => $cat->id]) }}" 
                   class="group relative"
                   data-aos="fade-up"
                   data-aos-delay="{{ $loop->index * 75 }}">
                    <div class="relative bg-gradient-to-br from-sand to-cream rounded-3xl p-6 text-center hover:from-primary hover:to-green-700 transition-all duration-500 overflow-hidden">
                        <!-- Effet cercle au survol -->
                        <div class="absolute inset-0 bg-accent/20 rounded-full scale-0 group-hover:scale-150 transition-transform duration-700 origin-center"></div>
                        
                        <div class="relative z-10">
                            <div class="w-20 h-20 mx-auto mb-4 rounded-2xl overflow-hidden bg-white shadow-lg group-hover:shadow-xl group-hover:scale-110 transition-all duration-300 ring-4 ring-white">
                                @if($cat->image)
                                    <img src="{{ asset('storage/' . $cat->image) }}" 
                                         alt="{{ $cat->nom_categorie }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary/10 to-accent/10">
                                        <i class="fas fa-leaf text-2xl text-primary/50"></i>
                                    </div>
                                @endif
                            </div>
                            <h3 class="text-sm font-semibold text-gray-700 group-hover:text-white transition-colors duration-300 line-clamp-2">
                                {{ $cat->nom_categorie }}
                            </h3>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA WhatsApp amélioré -->
<section class="py-20 relative overflow-hidden">
    <!-- Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-green-600 via-green-700 to-primary"></div>
    <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\"40\" height=\"40\" viewBox=\"0 0 40 40\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.4\" fill-rule=\"evenodd\"%3E%3Cpath d=\"M0 40L40 0H20L0 20M40 40V20L20 40\"/%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <!-- Cercles décoratifs -->
    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2 blur-2xl"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-accent/20 rounded-full translate-y-1/2 -translate-x-1/2 blur-3xl"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white/10 backdrop-blur-lg rounded-3xl p-8 md:p-12 border border-white/20">
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <!-- Icône WhatsApp -->
                    <div class="flex-shrink-0" data-aos="zoom-in">
                        <div class="w-24 h-24 bg-white rounded-3xl flex items-center justify-center shadow-2xl shadow-black/20 group-hover:rotate-6 transition-transform">
                            <i class="fab fa-whatsapp text-5xl text-green-500"></i>
                        </div>
                    </div>
                    
                    <!-- Contenu -->
                    <div class="flex-1 text-center md:text-left">
                        <h2 class="font-cormorant text-3xl md:text-4xl font-bold text-white mb-3" data-aos="fade-up">
                            Une question ? Un conseil ?
                        </h2>
                        <p class="text-white/80 text-lg mb-6" data-aos="fade-up" data-aos-delay="100">
                            Notre équipe est disponible pour vous aider à choisir les meilleurs produits pour vos besoins
                        </p>
                        <a href="https://wa.me/221708249559?text=Bonjour%20Tolou%20Diapy,%20j'ai%20une%20question%20concernant%20vos%20produits" 
                           target="_blank"
                           class="inline-flex items-center gap-3 px-8 py-4 bg-white text-green-600 rounded-2xl font-semibold hover:bg-cream hover:scale-105 transition-all shadow-xl hover:shadow-2xl"
                           data-aos="fade-up" 
                           data-aos-delay="200">
                            <i class="fab fa-whatsapp text-2xl"></i>
                            <span>Discuter sur WhatsApp</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('css')
<style>
    .line-clamp-1 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 1;
    }
    .line-clamp-2 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }
    
    /* Animation pour les cartes */
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    /* Select custom arrow */
    select {
        background-image: none;
    }
    
    /* Pagination styling */
    .pagination {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
        flex-wrap: wrap;
    }
    .pagination > * {
        padding: 0.75rem 1rem;
        border-radius: 1rem;
        background: white;
        color: #1B4332;
        font-weight: 500;
        transition: all 0.3s;
    }
    .pagination > *:hover {
        background: #1B4332;
        color: white;
    }
    .pagination .active {
        background: #1B4332;
        color: white;
    }
</style>
@endpush
