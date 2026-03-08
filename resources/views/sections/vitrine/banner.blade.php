{{-- Hero Section - Moderne & Immersive --}}
<section class="relative min-h-[90vh] flex items-center overflow-hidden">
    {{-- Background Image with Parallax Effect --}}
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1625246333195-78d9c38ad449?q=80&w=2000" 
             class="w-full h-full object-cover scale-105" 
             alt="Champs agricoles Tolou Diapy"
             style="transform: translateY(var(--scroll-offset, 0));">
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
                    <span class="text-sm font-medium tracking-wide">Produits du Sénégal</span>
                </div>

                {{-- Heading --}}
                <h1 class="font-serif text-5xl md:text-6xl lg:text-7xl leading-[1.1] mb-6">
                    Du bon,
                    <span class="block text-accent italic">tout simplement</span>
                </h1>

                {{-- Description --}}
                <p class="text-lg text-white/80 leading-relaxed mb-10 max-w-md">
                    On travaille avec des producteurs locaux qu'on connaît bien. Légumes, fruits, viandes... tout vient de fermes sénégalaises, livré chez vous à Dakar.
                </p>

                {{-- CTA Buttons --}}
                <div class="flex flex-wrap gap-4">
                    <a href="#boutique" 
                       class="group inline-flex items-center gap-3 bg-accent hover:bg-accent-dark text-white px-8 py-4 rounded-2xl font-medium transition-all duration-300 shadow-lg hover:shadow-xl btn-shine">
                        <span>Explorer la boutique</span>
                        <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="#engagement" 
                       class="inline-flex items-center gap-3 bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white px-8 py-4 rounded-2xl font-medium border border-white/20 transition-all duration-300">
                        <i class="fa-regular fa-circle-play"></i>
                        <span>Notre histoire</span>
                    </a>
                </div>

                {{-- Trust Badges --}}
                <div class="flex items-center gap-6 mt-12 pt-8 border-t border-white/10">
                    <div class="text-center">
                        <span class="block text-3xl font-serif font-bold text-accent">500+</span>
                        <span class="text-xs text-white/60 uppercase tracking-wider">Clients fidèles</span>
                    </div>
                    <div class="w-px h-12 bg-white/20"></div>
                    <div class="text-center">
                        <span class="block text-3xl font-serif font-bold text-accent">Local</span>
                        <span class="text-xs text-white/60 uppercase tracking-wider">100% sénégalais</span>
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
                            <div class="w-16 h-16 bg-accent/10 rounded-2xl flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-basket-shopping text-2xl text-accent"></i>
                            </div>
                            <div>
                                <h3 class="font-serif text-xl text-primary mb-1">Du frais, du vrai</h3>
                                <p class="text-sm text-gray-500">On choisit chaque produit nous-mêmes</p>
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="flex items-center gap-3 p-3 bg-sand rounded-xl">
                                <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-truck-fast text-primary text-sm"></i>
                                </div>
                                <div>
                                    <span class="block text-sm font-medium text-gray-800">Livraison Express</span>
                                    <span class="text-xs text-gray-500">Partout à Dakar</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 p-3 bg-sand rounded-xl">
                                <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-shield-check text-primary text-sm"></i>
                                </div>
                                <div>
                                    <span class="block text-sm font-medium text-gray-800">Toujours frais</span>
                                    <span class="text-xs text-gray-500">Pas content ? On rembourse</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 p-3 bg-sand rounded-xl">
                                <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                    <i class="fa-brands fa-whatsapp text-primary text-sm"></i>
                                </div>
                                <div>
                                    <span class="block text-sm font-medium text-gray-800">Support WhatsApp</span>
                                    <span class="text-xs text-gray-500">Réponse rapide</span>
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
        <div class="flex flex-col items-center gap-2">
            <span class="text-xs uppercase tracking-widest">Découvrir</span>
            <i class="fa-solid fa-chevron-down"></i>
        </div>
    </div>
</section>

{{-- Features Strip --}}
<section class="relative -mt-6 z-20 px-6 lg:px-12 mb-16">
    <div class="container mx-auto">
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100/50 p-2" data-aos="fade-up" data-aos-offset="-50">
            <div class="grid grid-cols-1 md:grid-cols-3">
                {{-- Feature 1 --}}
                <div class="flex items-center gap-4 p-6 rounded-xl hover:bg-sand/50 transition-colors duration-300 group cursor-pointer">
                    <div class="w-14 h-14 bg-primary/5 rounded-2xl flex items-center justify-center group-hover:bg-primary group-hover:text-white text-primary transition-all duration-300">
                        <i class="fa-solid fa-seedling text-xl"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-800 mb-0.5">Culture naturelle</h4>
                        <p class="text-sm text-gray-500">Pas de produits chimiques</p>
                    </div>
                </div>

                {{-- Feature 2 --}}
                <div class="flex items-center gap-4 p-6 rounded-xl hover:bg-sand/50 transition-colors duration-300 group cursor-pointer border-x border-gray-100 md:border-x">
                    <div class="w-14 h-14 bg-accent/5 rounded-2xl flex items-center justify-center group-hover:bg-accent group-hover:text-white text-accent transition-all duration-300">
                        <i class="fa-solid fa-clock text-xl"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-800 mb-0.5">Livré en 24h</h4>
                        <p class="text-sm text-gray-500">Partout à Dakar</p>
                    </div>
                </div>

                {{-- Feature 3 --}}
                <div class="flex items-center gap-4 p-6 rounded-xl hover:bg-sand/50 transition-colors duration-300 group cursor-pointer">
                    <div class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center group-hover:bg-green-600 group-hover:text-white text-green-600 transition-all duration-300">
                        <i class="fa-solid fa-hand-holding-heart text-xl"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-800 mb-0.5">Direct ferme</h4>
                        <p class="text-sm text-gray-500">Moins d'intermédiaires</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
