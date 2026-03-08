{{-- Carte Produit --}}
<div class="group bg-white rounded-3xl shadow-lg shadow-gray-200/50 overflow-hidden hover:shadow-2xl hover:shadow-primary/10 transition-all duration-500 transform hover:-translate-y-2" 
     data-aos="fade-up" 
     data-aos-delay="{{ ($loop->index ?? 0) % 4 * 100 }}">
    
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
        
        <!-- Badge stock limité -->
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
