{{-- Boutique Section - Élégante & Moderne --}}
<section id="boutique" class="py-24 bg-white">
    <div class="container mx-auto px-6 lg:px-12">
        
        {{-- Section Header --}}
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-16">
            <div data-aos="fade-right" data-aos-duration="600">
                <span class="inline-flex items-center gap-2 text-accent text-sm font-medium tracking-wider uppercase mb-4">
                    <span class="w-8 h-px bg-accent"></span>
                    Nos Produits
                </span>
                <h2 class="font-serif text-4xl md:text-5xl text-primary leading-tight">
                    La sélection<br>
                    <span class="text-accent">du moment</span>
                </h2>
            </div>
            <div class="flex items-center gap-3" data-aos="fade-left" data-aos-duration="600">
                <a href="{{ route('boutique') }}" class="inline-flex items-center gap-2 text-primary hover:text-accent font-medium transition-colors duration-300">
                    Voir tout le catalogue
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

        {{-- Products Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">

            @forelse($produits->take(3) as $produit)
            <article class="group bg-sand rounded-3xl overflow-hidden card-hover" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="relative aspect-square overflow-hidden">
                    @if($produit->image)
                        <img src="{{ Str::startsWith($produit->image, 'http') ? $produit->image : asset('storage/'.$produit->image) }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                             alt="{{ $produit->nom_produit }}">
                    @else
                        <div class="w-full h-full bg-gray-200 flex items-center justify-content-center">
                            <i class="fa-solid fa-image text-4xl text-gray-400"></i>
                        </div>
                    @endif
                    {{-- Badge catégorie --}}
                    <div class="absolute top-4 left-4">
                        <span class="inline-flex items-center gap-1.5 bg-primary text-white text-xs font-medium px-3 py-1.5 rounded-full">
                            <i class="fa-solid fa-tag text-[10px]"></i> {{ Str::limit($produit->categorie->nom_categorie ?? 'Produit', 12) }}
                        </span>
                    </div>
                    @if($produit->stock_disponible <= 5 && $produit->stock_disponible > 0)
                        <div class="absolute top-4 right-4">
                            <span class="inline-flex items-center gap-1.5 bg-orange-500 text-white text-xs font-medium px-3 py-1.5 rounded-full animate-pulse">
                                Stock limité
                            </span>
                        </div>
                    @endif
                    {{-- Quick Actions --}}
                    <div class="absolute bottom-4 right-4 flex gap-2 opacity-0 group-hover:opacity-100 translate-y-4 group-hover:translate-y-0 transition-all duration-300">
                        <button onclick="ajouterAuPanier({{ $produit->id }})"
                                class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-gray-700 hover:bg-primary hover:text-white shadow-lg transition-colors duration-300">
                            <i class="fa-solid fa-cart-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="font-serif text-xl text-primary mb-2 group-hover:text-accent transition-colors">{{ $produit->nom_produit }}</h3>
                    @if($produit->description)
                        <p class="text-sm text-gray-500 mb-4 line-clamp-2">{{ $produit->description }}</p>
                    @endif
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-2xl font-bold text-primary">{{ number_format($produit->prix_unitaire, 0, ',', ' ') }} F</span>
                        </div>
                        <a href="https://wa.me/221708249559?text=Bonjour, je souhaite commander : {{ urlencode($produit->nom_produit) }}" target="_blank"
                           class="w-10 h-10 bg-green-500 hover:bg-green-600 rounded-xl flex items-center justify-center text-white transition-colors duration-300">
                            <i class="fa-brands fa-whatsapp text-lg"></i>
                        </a>
                    </div>
                </div>
            </article>
            @empty
            @endforelse

            {{-- CTA Card --}}
            <article class="group relative bg-primary rounded-3xl overflow-hidden card-hover flex flex-col justify-center items-center text-center p-8 min-h-[400px]" data-aos="fade-up" data-aos-delay="300">
                <div class="absolute inset-0 opacity-10">
                    <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                        <defs>
                            <pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse">
                                <circle cx="1" cy="1" r="1" fill="white"/>
                            </pattern>
                        </defs>
                        <rect width="100" height="100" fill="url(#grid)"/>
                    </svg>
                </div>
                <div class="relative z-10">
                    <div class="w-20 h-20 bg-white/10 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="fa-solid fa-basket-shopping text-3xl text-white"></i>
                    </div>
                    <h3 class="font-serif text-2xl text-white mb-3">Découvrez Plus</h3>
                    <p class="text-white/70 mb-8 max-w-[200px] mx-auto text-sm">Explorez notre catalogue complet de produits frais du terroir.</p>
                    <a href="{{ route('boutique') }}"
                       class="inline-flex items-center gap-2 bg-white text-primary px-6 py-3 rounded-xl font-medium hover:bg-accent hover:text-white transition-all duration-300">
                        Voir la boutique
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-accent/20 rounded-full"></div>
                <div class="absolute -top-5 -left-5 w-20 h-20 bg-white/5 rounded-full"></div>
            </article>
        </div>

        {{-- Categories Quick Links --}}
        <div class="mt-16 flex flex-wrap justify-center gap-3" data-aos="fade-up" data-aos-delay="100">
            @foreach($categories as $categorie)
                <a href="{{ route('boutique') }}?categorie={{ $categorie->id }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-sand hover:bg-primary hover:text-white rounded-full text-sm font-medium text-gray-600 transition-all duration-300">
                    <i class="fa-solid fa-tag"></i> {{ $categorie->nom_categorie }}
                </a>
            @endforeach
        </div>
    </div>
</section>
