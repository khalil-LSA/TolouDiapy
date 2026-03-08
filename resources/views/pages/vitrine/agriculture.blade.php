@extends('layouts.app')

@section('title', 'Agriculture - Tolou Diapy')

@section('content')
<!-- Hero Section - Style Immersif -->
<section class="relative min-h-[90vh] flex items-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1464226184884-fa280b87c399?q=80&w=2000" 
             class="w-full h-full object-cover scale-105" 
             alt="Agriculture Tolou Diapy">
        <div class="absolute inset-0 bg-gradient-to-r from-primary/95 via-primary/70 to-primary/30"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-primary/50 via-transparent to-transparent"></div>
    </div>

    <!-- Éléments décoratifs animés -->
    <div class="absolute top-20 right-20 w-96 h-96 bg-green-400/20 rounded-full blur-3xl animate-pulse hidden lg:block"></div>
    <div class="absolute bottom-32 left-10 w-64 h-64 bg-white/10 rounded-full blur-2xl animate-float"></div>
    <div class="absolute top-1/3 right-1/4 w-40 h-40 bg-accent/20 rounded-full blur-xl animate-float hidden md:block" style="animation-delay: 1.5s;"></div>

    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <!-- Contenu gauche -->
            <div class="text-white" data-aos="fade-up" data-aos-duration="800">
                <div class="inline-flex items-center gap-2 px-5 py-2.5 bg-white/10 backdrop-blur-md rounded-full border border-white/20 mb-8">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                    <span class="text-sm font-medium tracking-wide">Fruits, Légumes & Épices</span>
                </div>

                <h1 class="font-serif text-5xl md:text-6xl lg:text-7xl leading-[1.05] mb-6">
                    Du jardin
                    <span class="block text-accent italic mt-2">à votre cuisine</span>
                </h1>

                <p class="text-lg md:text-xl text-white/85 leading-relaxed mb-8 max-w-lg">
                    Légumes bien croquants, fruits mûrs à point, épices qui ont du goût. Récoltés le matin, livrés chez vous dans la journée.
                </p>

                <div class="flex flex-wrap gap-4 mb-12">
                    <a href="#legumes" 
                       class="group inline-flex items-center gap-3 bg-accent hover:bg-accent/90 text-white px-7 py-4 rounded-2xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-1">
                        <i class="fa-solid fa-seedling"></i>
                        <span>Explorer nos produits</span>
                        <i class="fa-solid fa-arrow-down group-hover:translate-y-1 transition-transform"></i>
                    </a>
                    <a href="https://wa.me/221708249559" 
                       target="_blank"
                       class="inline-flex items-center gap-3 bg-white/15 hover:bg-white/25 backdrop-blur-sm text-white px-7 py-4 rounded-2xl font-medium border border-white/25 transition-all duration-300">
                        <i class="fab fa-whatsapp text-xl"></i>
                        <span>Commander</span>
                    </a>
                </div>

                <div class="flex items-center gap-8 pt-8 border-t border-white/15">
                    <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                        <span class="block text-4xl font-serif font-bold text-accent">3</span>
                        <span class="text-xs text-white/60 uppercase tracking-wider mt-1">Catégories</span>
                    </div>
                    <div class="w-px h-14 bg-white/20"></div>
                    <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                        <span class="block text-4xl font-serif font-bold text-accent">Bio</span>
                        <span class="text-xs text-white/60 uppercase tracking-wider mt-1">Certifié</span>
                    </div>
                    <div class="w-px h-14 bg-white/20"></div>
                    <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                        <span class="block text-4xl font-serif font-bold text-accent">Frais</span>
                        <span class="text-xs text-white/60 uppercase tracking-wider mt-1">Du potager</span>
                    </div>
                </div>
            </div>

            <!-- Carte flottante droite -->
            <div class="hidden lg:block" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                <div class="relative">
                    <!-- Carte principale -->
                    <div class="bg-white/95 backdrop-blur-xl rounded-3xl p-8 shadow-2xl max-w-md ml-auto animate-float">
                        <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                            <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg">
                                <i class="fa-solid fa-leaf text-2xl text-white"></i>
                            </div>
                            <div>
                                <h3 class="font-serif text-xl text-primary font-bold">Culture naturelle</h3>
                                <p class="text-sm text-gray-500">Comme au village, sans chimie</p>
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="group flex items-center gap-4 p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl hover:shadow-md transition-all cursor-pointer">
                                <div class="w-12 h-12 bg-green-500/10 rounded-xl flex items-center justify-center group-hover:bg-green-500 transition-colors">
                                    <i class="fa-solid fa-sun text-green-600 group-hover:text-white transition-colors"></i>
                                </div>
                                <div>
                                    <span class="block text-sm font-semibold text-gray-800">Mûris au soleil</span>
                                    <span class="text-xs text-gray-500">On récolte quand c'est prêt</span>
                                </div>
                            </div>
                            <div class="group flex items-center gap-4 p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl hover:shadow-md transition-all cursor-pointer">
                                <div class="w-12 h-12 bg-green-500/10 rounded-xl flex items-center justify-center group-hover:bg-green-500 transition-colors">
                                    <i class="fa-solid fa-ban text-green-600 group-hover:text-white transition-colors"></i>
                                </div>
                                <div>
                                    <span class="block text-sm font-semibold text-gray-800">Sans Pesticides</span>
                                    <span class="text-xs text-gray-500">Culture 100% naturelle</span>
                                </div>
                            </div>
                            <div class="group flex items-center gap-4 p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl hover:shadow-md transition-all cursor-pointer">
                                <div class="w-12 h-12 bg-green-500/10 rounded-xl flex items-center justify-center group-hover:bg-green-500 transition-colors">
                                    <i class="fa-solid fa-hand-holding-heart text-green-600 group-hover:text-white transition-colors"></i>
                                </div>
                                <div>
                                    <span class="block text-sm font-semibold text-gray-800">Direct ferme</span>
                                    <span class="text-xs text-gray-500">Moins d'intermédiaires</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Badge flottant -->
                    <div class="absolute -bottom-6 -left-6 bg-green-500 text-white px-6 py-3 rounded-2xl shadow-xl animate-bounce-slow">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-wheat-awn"></i>
                            <span class="font-bold">Naturel</span>
                        </div>
                    </div>

                    <!-- Mini carte flottante -->
                    <div class="absolute -top-4 -right-4 bg-accent text-white p-4 rounded-2xl shadow-lg animate-float" style="animation-delay: 0.5s;">
                        <i class="fa-solid fa-award text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll indicator -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce hidden md:block">
        <a href="#legumes" class="w-12 h-12 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center text-white hover:bg-white/20 transition-colors">
            <i class="fa-solid fa-chevron-down"></i>
        </a>
    </div>
</section>

<!-- Navigation Catégories Sticky -->
<nav class="sticky top-0 z-40 bg-white/95 backdrop-blur-lg shadow-md border-b border-gray-100">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-center gap-2 md:gap-6 py-4 overflow-x-auto scrollbar-hide">
            <a href="#legumes" class="flex items-center gap-2 px-6 py-3 bg-green-50 text-green-600 rounded-xl font-medium hover:bg-green-100 transition-colors whitespace-nowrap">
                <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999?w=100&h=100&fit=crop" class="w-6 h-6 rounded-full object-cover" alt="Légumes">
                <span>Légumes</span>
            </a>
            <a href="#fruits" class="flex items-center gap-2 px-6 py-3 bg-orange-50 text-orange-600 rounded-xl font-medium hover:bg-orange-100 transition-colors whitespace-nowrap">
                <img src="https://images.unsplash.com/photo-1619566636858-adf3ef46400b?w=100&h=100&fit=crop" class="w-6 h-6 rounded-full object-cover" alt="Fruits">
                <span>Fruits</span>
            </a>
            <a href="#epices" class="flex items-center gap-2 px-6 py-3 bg-red-50 text-red-600 rounded-xl font-medium hover:bg-red-100 transition-colors whitespace-nowrap">
                <img src="https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=100&h=100&fit=crop" class="w-6 h-6 rounded-full object-cover" alt="Épices">
                <span>Épices</span>
            </a>
        </div>
    </div>
</nav>

<!-- Section Légumes -->
@if($legumes->count() > 0)
<section id="legumes" class="py-20 bg-gradient-to-b from-green-50 via-white to-sand relative overflow-hidden">
    <!-- Décoration -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-green-100/60 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-emerald-100/40 rounded-full translate-y-1/2 -translate-x-1/2 blur-2xl"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <!-- Header de section stylé -->
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-12">
            <div class="flex items-start gap-5" data-aos="fade-right">
                <div class="w-20 h-20 rounded-3xl overflow-hidden shadow-xl shadow-green-200 transform -rotate-3">
                    <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999?w=200&h=200&fit=crop" class="w-full h-full object-cover" alt="Légumes">
                </div>
                <div>
                    <span class="inline-block px-3 py-1 bg-green-100 text-green-600 rounded-full text-xs font-semibold uppercase tracking-wider mb-2">Du potager</span>
                    <h2 class="font-serif text-4xl md:text-5xl text-primary font-bold">Légumes frais</h2>
                    <p class="text-gray-500 mt-2 max-w-md">Récoltés le matin dans nos fermes partenaires. Encore pleins de terre parfois !</p>
                </div>
            </div>
            <div class="flex items-center gap-3" data-aos="fade-left">
                <div class="flex items-center gap-2 px-4 py-2 bg-green-50 rounded-full">
                    <i class="fa-solid fa-check-circle text-green-500"></i>
                    <span class="text-sm text-green-600 font-medium">100% Bio</span>
                </div>
                <span class="text-sm text-gray-400">{{ $legumes->count() }} produits</span>
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($legumes as $produit)
                @include('components.product-card', ['produit' => $produit])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Bannière Nutrition -->
<section class="py-20 bg-gradient-to-r from-green-600 via-emerald-600 to-teal-600 relative overflow-hidden">
    <!-- Pattern décoratif -->
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
            <defs>
                <pattern id="leaf-pattern" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                    <path d="M10 0 Q15 10 10 20 Q5 10 10 0" fill="white" opacity="0.3"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#leaf-pattern)"/>
        </svg>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 text-center">
            <div class="p-6" data-aos="fade-up" data-aos-delay="0">
                <div class="w-20 h-20 bg-white/15 backdrop-blur-sm rounded-3xl flex items-center justify-center mx-auto mb-4 border border-white/20">
                    <i class="fa-solid fa-apple-whole text-3xl text-white"></i>
                </div>
                <h3 class="font-serif text-2xl text-white mb-2">Vitamines</h3>
                <p class="text-white/70 text-sm">Riches en vitamines A, C, E pour booster votre immunité</p>
            </div>
            <div class="p-6" data-aos="fade-up" data-aos-delay="100">
                <div class="w-20 h-20 bg-white/15 backdrop-blur-sm rounded-3xl flex items-center justify-center mx-auto mb-4 border border-white/20">
                    <i class="fa-solid fa-heart-pulse text-3xl text-white"></i>
                </div>
                <h3 class="font-serif text-2xl text-white mb-2">Antioxydants</h3>
                <p class="text-white/70 text-sm">Protégez vos cellules avec nos fruits et légumes frais</p>
            </div>
            <div class="p-6" data-aos="fade-up" data-aos-delay="200">
                <div class="w-20 h-20 bg-white/15 backdrop-blur-sm rounded-3xl flex items-center justify-center mx-auto mb-4 border border-white/20">
                    <i class="fa-solid fa-bolt text-3xl text-white"></i>
                </div>
                <h3 class="font-serif text-2xl text-white mb-2">Énergie</h3>
                <p class="text-white/70 text-sm">Des nutriments essentiels pour votre vitalité quotidienne</p>
            </div>
            <div class="p-6" data-aos="fade-up" data-aos-delay="300">
                <div class="w-20 h-20 bg-white/15 backdrop-blur-sm rounded-3xl flex items-center justify-center mx-auto mb-4 border border-white/20">
                    <i class="fa-solid fa-spa text-3xl text-white"></i>
                </div>
                <h3 class="font-serif text-2xl text-white mb-2">Bien-être</h3>
                <p class="text-white/70 text-sm">Une alimentation saine pour un corps en pleine forme</p>
            </div>
        </div>
    </div>
</section>

<!-- Section Fruits -->
@if($fruits->count() > 0)
<section id="fruits" class="py-20 bg-gradient-to-b from-orange-50 via-white to-cream relative overflow-hidden">
    <div class="absolute top-1/2 right-0 w-96 h-96 bg-orange-100/60 rounded-full translate-x-1/2 blur-3xl"></div>
    <div class="absolute top-0 left-0 w-64 h-64 bg-yellow-100/40 rounded-full -translate-y-1/2 -translate-x-1/2 blur-2xl"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-12">
            <div class="flex items-start gap-5" data-aos="fade-right">
                <div class="w-20 h-20 rounded-3xl overflow-hidden shadow-xl shadow-orange-200 transform rotate-3">
                    <img src="https://images.unsplash.com/photo-1619566636858-adf3ef46400b?w=200&h=200&fit=crop" class="w-full h-full object-cover" alt="Fruits">
                </div>
                <div>
                    <span class="inline-block px-3 py-1 bg-orange-100 text-orange-600 rounded-full text-xs font-semibold uppercase tracking-wider mb-2">Gorgés de Soleil</span>
                    <h2 class="font-serif text-4xl md:text-5xl text-primary font-bold">Fruits de Saison</h2>
                    <p class="text-gray-500 mt-2 max-w-md">Fruits mûrs à point, cueillis au meilleur moment pour une saveur incomparable</p>
                </div>
            </div>
            <div class="flex items-center gap-3" data-aos="fade-left">
                <div class="flex items-center gap-2 px-4 py-2 bg-orange-50 rounded-full">
                    <i class="fa-solid fa-sun text-orange-500"></i>
                    <span class="text-sm text-orange-600 font-medium">Mûris naturellement</span>
                </div>
                <span class="text-sm text-gray-400">{{ $fruits->count() }} produits</span>
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($fruits as $produit)
                @include('components.product-card', ['produit' => $produit])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Citation / Philosophie -->
<section class="py-20 bg-primary/5 relative">
    <div class="container mx-auto px-4">
        <div class="max-w-5xl mx-auto">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div data-aos="fade-right">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1574323347407-f5e1ad6d020b?w=600" 
                             alt="Agriculteur Sénégalais" 
                             class="rounded-3xl shadow-2xl w-full h-80 object-cover">
                        <div class="absolute -bottom-6 -right-6 bg-accent text-white p-6 rounded-2xl shadow-xl">
                            <i class="fa-solid fa-quote-right text-4xl opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div data-aos="fade-left">
                    <div class="w-16 h-16 bg-accent/10 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fa-solid fa-heart text-2xl text-accent"></i>
                    </div>
                    <blockquote class="font-serif text-2xl md:text-3xl text-primary leading-relaxed mb-6">
                        "Nous cultivons avec le cœur pour que chaque fruit, chaque légume raconte l'histoire de notre terre sénégalaise."
                    </blockquote>
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-primary rounded-full flex items-center justify-center text-white font-bold text-xl">
                            TD
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">L'équipe Tolou Diapy</p>
                            <p class="text-sm text-gray-500">Agriculteurs passionnés</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Épices -->
@if($epices->count() > 0)
<section id="epices" class="py-20 bg-gradient-to-b from-red-50 via-white to-sand relative overflow-hidden">
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-red-100/50 rounded-full translate-y-1/2 translate-x-1/2 blur-3xl"></div>
    <div class="absolute top-1/2 left-0 w-64 h-64 bg-orange-100/40 rounded-full -translate-x-1/2 blur-2xl"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-12">
            <div class="flex items-start gap-5" data-aos="fade-right">
                <div class="w-20 h-20 rounded-3xl overflow-hidden shadow-xl shadow-red-200 transform -rotate-6">
                    <img src="https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=200&h=200&fit=crop" class="w-full h-full object-cover" alt="Épices">
                </div>
                <div>
                    <span class="inline-block px-3 py-1 bg-red-100 text-red-600 rounded-full text-xs font-semibold uppercase tracking-wider mb-2">Aromatiques</span>
                    <h2 class="font-serif text-4xl md:text-5xl text-primary font-bold">Épices & Aromates</h2>
                    <p class="text-gray-500 mt-2 max-w-md">Épices fraîches et aromates du jardin pour sublimer toutes vos recettes traditionnelles</p>
                </div>
            </div>
            <div class="flex items-center gap-3" data-aos="fade-left">
                <div class="flex items-center gap-2 px-4 py-2 bg-red-50 rounded-full">
                    <i class="fa-solid fa-fire text-red-500"></i>
                    <span class="text-sm text-red-600 font-medium">Saveurs intenses</span>
                </div>
                <span class="text-sm text-gray-400">{{ $epices->count() }} produits</span>
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($epices as $produit)
                @include('components.product-card', ['produit' => $produit])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Recettes Suggérées -->
<section class="py-20 bg-cream">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="inline-block px-4 py-2 bg-accent/10 text-accent rounded-full text-sm font-semibold uppercase tracking-wider mb-4">Inspiration Cuisine</span>
            <h2 class="font-serif text-4xl md:text-5xl text-primary mb-4">Sublimez vos plats</h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Nos produits frais sont parfaits pour vos recettes traditionnelles sénégalaises</p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <div class="group bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500" data-aos="fade-up" data-aos-delay="0">
                <div class="h-48 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1604329760661-e71dc83f8f26?w=600" alt="Thieboudienne" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                </div>
                <div class="p-6">
                    <h3 class="font-serif text-xl text-primary mb-2">Thiéboudienne</h3>
                    <p class="text-gray-500 text-sm mb-4">Le plat national avec nos légumes frais : carottes, aubergines, oignons...</p>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-green-50 text-green-600 rounded-full text-xs">Carottes</span>
                        <span class="px-3 py-1 bg-green-50 text-green-600 rounded-full text-xs">Aubergines</span>
                        <span class="px-3 py-1 bg-red-50 text-red-600 rounded-full text-xs">Piment</span>
                    </div>
                </div>
            </div>
            
            <div class="group bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500" data-aos="fade-up" data-aos-delay="100">
                <div class="h-48 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600" alt="Salade Fraîche" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                </div>
                <div class="p-6">
                    <h3 class="font-serif text-xl text-primary mb-2">Salades Fraîches</h3>
                    <p class="text-gray-500 text-sm mb-4">Composez des salades vitaminées avec nos tomates et légumes croquants</p>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-red-50 text-red-600 rounded-full text-xs">Tomates</span>
                        <span class="px-3 py-1 bg-green-50 text-green-600 rounded-full text-xs">Oignons</span>
                        <span class="px-3 py-1 bg-green-50 text-green-600 rounded-full text-xs">Persil</span>
                    </div>
                </div>
            </div>
            
            <div class="group bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500" data-aos="fade-up" data-aos-delay="200">
                <div class="h-48 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1546548970-71785318a17b?w=600" alt="Jus de Fruits" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                </div>
                <div class="p-6">
                    <h3 class="font-serif text-xl text-primary mb-2">Jus Vitaminés</h3>
                    <p class="text-gray-500 text-sm mb-4">Préparez des jus frais avec nos mangues, oranges et gingembre</p>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-orange-50 text-orange-600 rounded-full text-xs">Mangues</span>
                        <span class="px-3 py-1 bg-orange-50 text-orange-600 rounded-full text-xs">Oranges</span>
                        <span class="px-3 py-1 bg-yellow-50 text-yellow-600 rounded-full text-xs">Gingembre</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA WhatsApp Amélioré -->
<section class="py-24 bg-gradient-to-br from-green-600 via-emerald-600 to-teal-700 relative overflow-hidden">
    <!-- Éléments décoratifs -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2 blur-2xl"></div>
    <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-accent/10 rounded-full translate-y-1/2 -translate-x-1/2 blur-3xl"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] border border-white/5 rounded-full"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] border border-white/5 rounded-full"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12" data-aos="fade-up">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full border border-white/20 mb-6">
                    <i class="fa-solid fa-seedling text-green-300"></i>
                    <span class="text-white text-sm">Fraîcheur garantie du potager</span>
                </div>
                <h2 class="font-serif text-4xl md:text-5xl lg:text-6xl text-white mb-6">
                    Envie de <span class="text-accent italic">fraîcheur</span> ?
                </h2>
                <p class="text-xl text-white/80 max-w-2xl mx-auto">
                    Commandez vos fruits, légumes et épices frais directement via WhatsApp. Livraison rapide à Dakar !
                </p>
            </div>
            
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4" data-aos="fade-up" data-aos-delay="100">
                <a href="https://wa.me/221708249559?text=Bonjour%20Tolou%20Diapy,%20je%20souhaite%20commander%20des%20produits%20agricoles" 
                   target="_blank"
                   class="group inline-flex items-center gap-4 px-10 py-5 bg-white text-green-600 rounded-2xl font-bold text-lg hover:bg-cream hover:scale-105 transition-all duration-300 shadow-2xl">
                    <i class="fab fa-whatsapp text-3xl group-hover:animate-bounce"></i>
                    <span>Commander sur WhatsApp</span>
                    <i class="fa-solid fa-arrow-right group-hover:translate-x-2 transition-transform"></i>
                </a>
                <a href="{{ route('boutique') }}"
                   class="inline-flex items-center gap-3 px-8 py-5 bg-white/10 backdrop-blur-sm text-white rounded-2xl font-semibold border border-white/20 hover:bg-white/20 transition-all">
                    <i class="fa-solid fa-store"></i>
                    <span>Voir la boutique</span>
                </a>
            </div>
            
            <div class="mt-12 flex flex-wrap items-center justify-center gap-8 text-white/60" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-clock"></i>
                    <span class="text-sm">Réponse en -2h</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-truck"></i>
                    <span class="text-sm">Livraison 24h</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-leaf"></i>
                    <span class="text-sm">Fraîcheur garantie</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
