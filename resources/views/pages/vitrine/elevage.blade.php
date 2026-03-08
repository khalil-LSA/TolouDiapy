@extends('layouts.app')

@section('title', 'Élevage - Tolou Diapy')

@section('content')
<!-- Hero Section - Style Immersif -->
<section class="relative min-h-[90vh] flex items-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1527153857715-3908f2bae5e8?q=80&w=2000" 
             class="w-full h-full object-cover scale-105" 
             alt="Élevage Tolou Diapy">
        <div class="absolute inset-0 bg-gradient-to-r from-primary/95 via-primary/70 to-primary/30"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-primary/50 via-transparent to-transparent"></div>
    </div>

    <!-- Éléments décoratifs animés -->
    <div class="absolute top-20 right-20 w-96 h-96 bg-accent/20 rounded-full blur-3xl animate-pulse hidden lg:block"></div>
    <div class="absolute bottom-32 left-10 w-64 h-64 bg-white/10 rounded-full blur-2xl animate-float"></div>
    <div class="absolute top-1/2 right-1/3 w-32 h-32 bg-cream/20 rounded-full blur-xl animate-float hidden md:block" style="animation-delay: 1s;"></div>

    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <!-- Contenu gauche -->
            <div class="text-white" data-aos="fade-up" data-aos-duration="800">
                <div class="inline-flex items-center gap-2 px-5 py-2.5 bg-white/10 backdrop-blur-md rounded-full border border-white/20 mb-8">
                    <span class="w-2 h-2 bg-red-400 rounded-full animate-pulse"></span>
                    <span class="text-sm font-medium tracking-wide">Viandes & Produits Laitiers</span>
                </div>

                <h1 class="font-serif text-5xl md:text-6xl lg:text-7xl leading-[1.05] mb-6">
                    De bonnes viandes,
                    <span class="block text-accent italic mt-2">d'éleveurs d'ici</span>
                </h1>

                <p class="text-lg md:text-xl text-white/85 leading-relaxed mb-8 max-w-lg">
                    Bœuf, mouton, poulet... Tout vient de fermes sénégalaises qu'on connaît. Abattage halal, livraison fraîche chez vous.
                </p>

                <div class="flex flex-wrap gap-4 mb-12">
                    <a href="#boeuf" 
                       class="group inline-flex items-center gap-3 bg-accent hover:bg-accent/90 text-white px-7 py-4 rounded-2xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-1">
                        <i class="fa-solid fa-drumstick-bite"></i>
                        <span>Découvrir nos viandes</span>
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
                        <span class="block text-4xl font-serif font-bold text-accent">4</span>
                        <span class="text-xs text-white/60 uppercase tracking-wider mt-1">Catégories</span>
                    </div>
                    <div class="w-px h-14 bg-white/20"></div>
                    <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                        <span class="block text-4xl font-serif font-bold text-accent">100%</span>
                        <span class="text-xs text-white/60 uppercase tracking-wider mt-1">Local</span>
                    </div>
                    <div class="w-px h-14 bg-white/20"></div>
                    <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                        <span class="block text-4xl font-serif font-bold text-accent">Halal</span>
                        <span class="text-xs text-white/60 uppercase tracking-wider mt-1">Certifié</span>
                    </div>
                </div>
            </div>

            <!-- Carte flottante droite -->
            <div class="hidden lg:block" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                <div class="relative">
                    <!-- Carte principale -->
                    <div class="bg-white/95 backdrop-blur-xl rounded-3xl p-8 shadow-2xl max-w-md ml-auto animate-float">
                        <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                            <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center shadow-lg">
                                <i class="fa-solid fa-cow text-2xl text-white"></i>
                            </div>
                            <div>
                                <h3 class="font-serif text-xl text-primary font-bold">Notre engagement</h3>
                                <p class="text-sm text-gray-500">De la bonne viande, c'est tout</p>
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="group flex items-center gap-4 p-4 bg-gradient-to-r from-sand to-cream rounded-2xl hover:shadow-md transition-all cursor-pointer">
                                <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-colors">
                                    <i class="fa-solid fa-check text-primary group-hover:text-white"></i>
                                </div>
                                <div>
                                    <span class="block text-sm font-semibold text-gray-800">Toujours frais</span>
                                    <span class="text-xs text-gray-500">Abattage tous les jours</span>
                                </div>
                            </div>
                            <div class="group flex items-center gap-4 p-4 bg-gradient-to-r from-sand to-cream rounded-2xl hover:shadow-md transition-all cursor-pointer">
                                <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-colors">
                                    <i class="fa-solid fa-leaf text-primary group-hover:text-white"></i>
                                </div>
                                <div>
                                    <span class="block text-sm font-semibold text-gray-800">Bien élevés</span>
                                    <span class="text-xs text-gray-500">Pas d'hormones ni antibios</span>
                                </div>
                            </div>
                            <div class="group flex items-center gap-4 p-4 bg-gradient-to-r from-sand to-cream rounded-2xl hover:shadow-md transition-all cursor-pointer">
                                <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-colors">
                                    <i class="fa-solid fa-truck-fast text-primary group-hover:text-white"></i>
                                </div>
                                <div>
                                    <span class="block text-sm font-semibold text-gray-800">Livré vite</span>
                                    <span class="text-xs text-gray-500">Dans la journée à Dakar</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Badge flottant -->
                    <div class="absolute -bottom-6 -left-6 bg-accent text-white px-6 py-3 rounded-2xl shadow-xl animate-bounce-slow">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-check"></i>
                            <span class="font-bold">Halal certifié</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll indicator -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce hidden md:block">
        <a href="#boeuf" class="w-12 h-12 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center text-white hover:bg-white/20 transition-colors">
            <i class="fa-solid fa-chevron-down"></i>
        </a>
    </div>
</section>

<!-- Navigation Catégories Sticky -->
<nav class="sticky top-0 z-40 bg-white/95 backdrop-blur-lg shadow-md border-b border-gray-100">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-center gap-2 md:gap-4 py-4 overflow-x-auto scrollbar-hide">
            <a href="#boeuf" class="flex items-center gap-2 px-5 py-2.5 bg-red-50 text-red-600 rounded-xl font-medium hover:bg-red-100 transition-colors whitespace-nowrap">
                <img src="https://images.unsplash.com/photo-1588168333986-5078d3ae3176?w=100&h=100&fit=crop" class="w-6 h-6 rounded-full object-cover" alt="Bœuf">
                <span>Bœuf</span>
            </a>
            <a href="#mouton" class="flex items-center gap-2 px-5 py-2.5 bg-orange-50 text-orange-600 rounded-xl font-medium hover:bg-orange-100 transition-colors whitespace-nowrap">
                <img src="https://images.unsplash.com/photo-1603048297172-c92544798d5a?w=100&h=100&fit=crop" class="w-6 h-6 rounded-full object-cover" alt="Mouton">
                <span>Mouton</span>
            </a>
            <a href="#volailles" class="flex items-center gap-2 px-5 py-2.5 bg-amber-50 text-amber-600 rounded-xl font-medium hover:bg-amber-100 transition-colors whitespace-nowrap">
                <img src="https://images.unsplash.com/photo-1587593810167-a84920ea0781?w=100&h=100&fit=crop" class="w-6 h-6 rounded-full object-cover" alt="Volailles">
                <span>Volailles</span>
            </a>
            <a href="#laitier" class="flex items-center gap-2 px-5 py-2.5 bg-blue-50 text-blue-600 rounded-xl font-medium hover:bg-blue-100 transition-colors whitespace-nowrap">
                <img src="https://images.unsplash.com/photo-1628088062854-d1870b4553da?w=100&h=100&fit=crop" class="w-6 h-6 rounded-full object-cover" alt="Laitiers">
                <span>Laitiers</span>
            </a>
        </div>
    </div>
</nav>

<!-- Section Bœuf -->
@if($boeuf->count() > 0)
<section id="boeuf" class="py-20 bg-gradient-to-b from-sand via-white to-sand relative overflow-hidden">
    <!-- Décoration -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-red-100/50 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <!-- Header de section stylé -->
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-12">
            <div class="flex items-start gap-5" data-aos="fade-right">
                <div class="w-20 h-20 rounded-3xl overflow-hidden shadow-xl shadow-red-200">
                    <img src="https://images.unsplash.com/photo-1588168333986-5078d3ae3176?w=200&h=200&fit=crop" class="w-full h-full object-cover" alt="Bœuf">
                </div>
                <div>
                    <span class="inline-block px-3 py-1 bg-red-100 text-red-600 rounded-full text-xs font-semibold uppercase tracking-wider mb-2">Bœuf local</span>
                    <h2 class="font-serif text-4xl md:text-5xl text-primary font-bold">Boucherie Bœuf</h2>
                    <p class="text-gray-500 mt-2 max-w-md">Du bœuf sénégalais élevé en plein air. Tendre et goûteux, comme on l'aime ici.</p>
                </div>
            </div>
            <div class="flex items-center gap-3" data-aos="fade-left">
                <span class="text-sm text-gray-400">{{ $boeuf->count() }} produits disponibles</span>
                <div class="w-px h-4 bg-gray-300"></div>
                <a href="#" class="text-primary font-medium hover:text-accent transition-colors flex items-center gap-1">
                    Voir tout <i class="fa-solid fa-arrow-right text-sm"></i>
                </a>
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($boeuf as $produit)
                @include('components.product-card', ['produit' => $produit])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Bannière Intermédiaire -->
<section class="py-16 bg-gradient-to-r from-primary via-green-700 to-primary relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-full h-full" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>
    <div class="container mx-auto px-4 relative z-10">
        <div class="flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="text-center md:text-left" data-aos="fade-right">
                <h3 class="font-serif text-3xl md:text-4xl text-white mb-2">Qualité Halal Certifiée</h3>
                <p class="text-white/80">Toutes nos viandes respectent les normes d'abattage rituel</p>
            </div>
            <div class="flex items-center gap-6" data-aos="fade-left">
                <div class="text-center px-6 py-4 bg-white/10 backdrop-blur-sm rounded-2xl border border-white/20">
                    <i class="fa-solid fa-certificate text-3xl text-accent mb-2"></i>
                    <span class="block text-white font-semibold">Certifié Halal</span>
                </div>
                <div class="text-center px-6 py-4 bg-white/10 backdrop-blur-sm rounded-2xl border border-white/20">
                    <i class="fa-solid fa-heart text-3xl text-accent mb-2"></i>
                    <span class="block text-white font-semibold">Bien-être Animal</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Mouton -->
@if($mouton->count() > 0)
<section id="mouton" class="py-20 bg-gradient-to-b from-cream via-white to-cream relative overflow-hidden">
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-orange-100/50 rounded-full translate-y-1/2 -translate-x-1/2 blur-3xl"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-12">
            <div class="flex items-start gap-5" data-aos="fade-right">
                <div class="w-20 h-20 rounded-3xl overflow-hidden shadow-xl shadow-orange-200">
                    <img src="https://images.unsplash.com/photo-1603048297172-c92544798d5a?w=200&h=200&fit=crop" class="w-full h-full object-cover" alt="Mouton">
                </div>
                <div>
                    <span class="inline-block px-3 py-1 bg-orange-100 text-orange-600 rounded-full text-xs font-semibold uppercase tracking-wider mb-2">Savoureux</span>
                    <h2 class="font-serif text-4xl md:text-5xl text-primary font-bold">Boucherie Mouton</h2>
                    <p class="text-gray-500 mt-2 max-w-md">Mouton ladoum et viandes ovines sélectionnées pour leur tendreté exceptionnelle</p>
                </div>
            </div>
            <div class="flex items-center gap-3" data-aos="fade-left">
                <span class="text-sm text-gray-400">{{ $mouton->count() }} produits disponibles</span>
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($mouton as $produit)
                @include('components.product-card', ['produit' => $produit])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Section Volailles -->
@if($volailles->count() > 0)
<section id="volailles" class="py-20 bg-gradient-to-b from-sand via-white to-sand relative overflow-hidden">
    <div class="absolute top-1/2 right-0 w-80 h-80 bg-amber-100/50 rounded-full translate-x-1/2 blur-3xl"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-12">
            <div class="flex items-start gap-5" data-aos="fade-right">
                <div class="w-20 h-20 rounded-3xl overflow-hidden shadow-xl shadow-amber-200">
                    <img src="https://images.unsplash.com/photo-1587593810167-a84920ea0781?w=200&h=200&fit=crop" class="w-full h-full object-cover" alt="Volailles">
                </div>
                <div>
                    <span class="inline-block px-3 py-1 bg-amber-100 text-amber-600 rounded-full text-xs font-semibold uppercase tracking-wider mb-2">Fermier</span>
                    <h2 class="font-serif text-4xl md:text-5xl text-primary font-bold">Volailles Fermières</h2>
                    <p class="text-gray-500 mt-2 max-w-md">Poulets et volailles élevés en plein air pour une chair ferme et savoureuse</p>
                </div>
            </div>
            <div class="flex items-center gap-3" data-aos="fade-left">
                <span class="text-sm text-gray-400">{{ $volailles->count() }} produits disponibles</span>
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($volailles as $produit)
                @include('components.product-card', ['produit' => $produit])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Témoignage Client -->
<section class="py-16 bg-primary/5 relative">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
            <div class="w-20 h-20 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fa-solid fa-quote-left text-3xl text-accent"></i>
            </div>
            <blockquote class="font-serif text-2xl md:text-3xl text-primary leading-relaxed mb-8">
                "La qualité de leurs viandes est incomparable. Depuis que j'ai découvert Tolou Diapy, je ne commande plus ailleurs. Le gigot de mouton est un délice !"
            </blockquote>
            <div class="flex items-center justify-center gap-4">
                <div class="w-14 h-14 bg-primary rounded-full flex items-center justify-center text-white font-bold text-xl">
                    F
                </div>
                <div class="text-left">
                    <p class="font-semibold text-gray-800">Fatou Diallo</p>
                    <p class="text-sm text-gray-500">Cliente fidèle depuis 2024</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Produits Laitiers -->
@if($laitier->count() > 0)
<section id="laitier" class="py-20 bg-gradient-to-b from-cream via-white to-sand relative overflow-hidden">
    <div class="absolute top-0 left-1/2 w-96 h-96 bg-blue-100/50 rounded-full -translate-y-1/2 -translate-x-1/2 blur-3xl"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-12">
            <div class="flex items-start gap-5" data-aos="fade-right">
                <div class="w-20 h-20 rounded-3xl overflow-hidden shadow-xl shadow-blue-200">
                    <img src="https://images.unsplash.com/photo-1628088062854-d1870b4553da?w=200&h=200&fit=crop" class="w-full h-full object-cover" alt="Produits Laitiers">
                </div>
                <div>
                    <span class="inline-block px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-xs font-semibold uppercase tracking-wider mb-2">Frais</span>
                    <h2 class="font-serif text-4xl md:text-5xl text-primary font-bold">Produits Laitiers</h2>
                    <p class="text-gray-500 mt-2 max-w-md">Lait frais, œufs fermiers et dérivés traditionnels du terroir</p>
                </div>
            </div>
            <div class="flex items-center gap-3" data-aos="fade-left">
                <span class="text-sm text-gray-400">{{ $laitier->count() }} produits disponibles</span>
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($laitier as $produit)
                @include('components.product-card', ['produit' => $produit])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA WhatsApp Amélioré -->
<section class="py-24 bg-gradient-to-br from-primary via-green-700 to-green-800 relative overflow-hidden">
    <!-- Éléments décoratifs -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2 blur-2xl"></div>
    <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-accent/10 rounded-full translate-y-1/2 -translate-x-1/2 blur-3xl"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] border border-white/5 rounded-full"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] border border-white/5 rounded-full"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12" data-aos="fade-up">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full border border-white/20 mb-6">
                    <i class="fab fa-whatsapp text-green-400"></i>
                    <span class="text-white text-sm">Commande rapide & facile</span>
                </div>
                <h2 class="font-serif text-4xl md:text-5xl lg:text-6xl text-white mb-6">
                    Prêt à commander vos <span class="text-accent italic">viandes fraîches</span> ?
                </h2>
                <p class="text-xl text-white/80 max-w-2xl mx-auto">
                    Contactez-nous directement sur WhatsApp pour passer commande. Livraison rapide partout à Dakar !
                </p>
            </div>
            
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4" data-aos="fade-up" data-aos-delay="100">
                <a href="https://wa.me/221708249559?text=Bonjour%20Tolou%20Diapy,%20je%20souhaite%20commander%20des%20produits%20d'élevage" 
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
            
            <div class="mt-12 flex items-center justify-center gap-8 text-white/60" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-clock"></i>
                    <span class="text-sm">Réponse en -2h</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-truck"></i>
                    <span class="text-sm">Livraison 24h</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-shield-check"></i>
                    <span class="text-sm">Paiement sécurisé</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
