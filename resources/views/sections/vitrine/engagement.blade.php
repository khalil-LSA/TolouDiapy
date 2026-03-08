{{-- Engagement Section - Notre Philosophie --}}
<section id="engagement" class="py-24 bg-sand overflow-hidden">
    <div class="container mx-auto px-6 lg:px-12">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            
            {{-- Image Side --}}
            <div class="relative" data-aos="fade-right" data-aos-duration="800">
                <div class="relative rounded-3xl overflow-hidden aspect-[4/5]">
                    <img src="https://images.unsplash.com/photo-1500937386664-56d1dfef3854?w=800&auto=format&fit=crop&q=80" 
                         class="w-full h-full object-cover" 
                         alt="Agriculteur Tolou Diapy">
                </div>
                
                {{-- Floating Stats Card --}}
                <div class="absolute -bottom-8 -right-8 bg-white rounded-2xl p-6 shadow-2xl max-w-[200px]" data-aos="fade-up" data-aos-delay="300">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-accent/10 rounded-2xl flex items-center justify-center">
                            <i class="fa-solid fa-users text-accent text-xl"></i>
                        </div>
                        <div>
                            <span class="block text-3xl font-serif font-bold text-primary">50+</span>
                            <span class="text-sm text-gray-500">Producteurs partenaires</span>
                        </div>
                    </div>
                </div>

                {{-- Decorative Element --}}
                <div class="absolute -top-6 -left-6 w-24 h-24 bg-accent/20 rounded-full blur-2xl"></div>
            </div>

            {{-- Content Side --}}
            <div data-aos="fade-left" data-aos-duration="800">
                <span class="inline-flex items-center gap-2 text-accent text-sm font-medium tracking-wider uppercase mb-6">
                    <span class="w-8 h-px bg-accent"></span>
                    Notre Engagement
                </span>
                
                <h2 class="font-serif text-4xl md:text-5xl text-primary leading-tight mb-6">
                    Du champ à l'assiette,<br>
                    <span class="text-accent">en toute transparence</span>
                </h2>

                <p class="text-lg text-gray-600 leading-relaxed mb-8">
                    Chez <strong class="text-primary">Tolou Diapy</strong>, nous croyons en une alimentation responsable. Nos produits sont cultivés avec soin par des agriculteurs locaux qui partagent nos valeurs de qualité et d'authenticité.
                </p>

                {{-- Features List --}}
                <div class="space-y-4 mb-10">
                    <div class="flex items-start gap-4 p-4 bg-white rounded-2xl">
                        <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-route text-primary"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-1">Circuit Court</h4>
                            <p class="text-sm text-gray-500">Du producteur au consommateur, sans intermédiaires inutiles.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 p-4 bg-white rounded-2xl">
                        <div class="w-12 h-12 bg-accent/10 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-heart text-accent"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-1">Soutien Local</h4>
                            <p class="text-sm text-gray-500">Chaque achat soutient directement nos agriculteurs sénégalais.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 p-4 bg-white rounded-2xl">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-certificate text-green-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-1">Traçabilité Totale</h4>
                            <p class="text-sm text-gray-500">Transparence sur l'origine et les méthodes de culture.</p>
                        </div>
                    </div>
                </div>

                <a href="#" class="inline-flex items-center gap-3 bg-primary hover:bg-primary-light text-white px-8 py-4 rounded-2xl font-medium transition-all duration-300 btn-shine">
                    <span>En savoir plus</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Newsletter Section --}}
<section class="py-24 bg-primary relative overflow-hidden">
    {{-- Decorative Elements --}}
    <div class="absolute top-0 left-0 w-96 h-96 bg-white/5 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 right-0 w-80 h-80 bg-accent/20 rounded-full blur-3xl translate-x-1/3 translate-y-1/3"></div>

    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <div class="max-w-3xl mx-auto text-center" data-aos="fade-up" data-aos-duration="800">
            {{-- Icon --}}
            <div class="w-20 h-20 bg-white/10 rounded-3xl flex items-center justify-center mx-auto mb-8">
                <i class="fa-regular fa-bell text-3xl text-accent"></i>
            </div>

            <h2 class="font-serif text-3xl md:text-5xl text-white mb-4">
                Restez connecté<br>
                <span class="text-accent">à la terre</span>
            </h2>
            <p class="text-lg text-white/70 mb-10 max-w-lg mx-auto">
                Recevez nos offres exclusives, les nouveautés et les conseils du terroir directement dans votre boîte mail.
            </p>

            {{-- Newsletter Form --}}
            <form class="flex flex-col sm:flex-row gap-4 max-w-xl mx-auto">
                <div class="flex-1 relative">
                    <input type="email" 
                           placeholder="Votre adresse email..." 
                           class="w-full bg-white/10 border border-white/20 rounded-2xl px-6 py-4 text-white placeholder-white/50 focus:outline-none focus:border-accent focus:bg-white/15 transition-all duration-300">
                </div>
                <button type="submit" 
                        class="bg-accent hover:bg-accent-dark text-white px-8 py-4 rounded-2xl font-medium transition-all duration-300 flex items-center justify-center gap-2 btn-shine">
                    <span>S'inscrire</span>
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>

            <p class="text-sm text-white/40 mt-6">
                <i class="fa-solid fa-lock mr-2"></i>
                Vos données sont protégées. Désinscription facile à tout moment.
            </p>
        </div>
    </div>
</section>

{{-- Testimonials Section --}}
<section class="py-24 bg-white">
    <div class="container mx-auto px-6 lg:px-12">
        {{-- Section Header --}}
        <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
            <span class="inline-flex items-center gap-2 text-accent text-sm font-medium tracking-wider uppercase mb-4">
                <span class="w-8 h-px bg-accent"></span>
                Témoignages
                <span class="w-8 h-px bg-accent"></span>
            </span>
            <h2 class="font-serif text-4xl md:text-5xl text-primary">
                Ce que disent<br>
                <span class="text-accent">nos clients</span>
            </h2>
        </div>

        {{-- Testimonials Grid --}}
        <div class="grid md:grid-cols-3 gap-8">
            {{-- Testimonial 1 --}}
            <div class="bg-sand rounded-3xl p-8" data-aos="fade-up" data-aos-delay="0">
                <div class="flex items-center gap-1 text-accent mb-4">
                    <i class="fa-solid fa-star text-sm"></i>
                    <i class="fa-solid fa-star text-sm"></i>
                    <i class="fa-solid fa-star text-sm"></i>
                    <i class="fa-solid fa-star text-sm"></i>
                    <i class="fa-solid fa-star text-sm"></i>
                </div>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    "Depuis que je commande chez Tolou Diapy, je redécouvre le vrai goût des légumes. Frais, savoureux et livrés à temps !"
                </p>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center">
                        <span class="font-serif text-primary font-bold">AN</span>
                    </div>
                    <div>
                        <span class="block font-semibold text-gray-800">Aminata N.</span>
                        <span class="text-sm text-gray-500">Dakar, Almadies</span>
                    </div>
                </div>
            </div>

            {{-- Testimonial 2 --}}
            <div class="bg-sand rounded-3xl p-8" data-aos="fade-up" data-aos-delay="100">
                <div class="flex items-center gap-1 text-accent mb-4">
                    <i class="fa-solid fa-star text-sm"></i>
                    <i class="fa-solid fa-star text-sm"></i>
                    <i class="fa-solid fa-star text-sm"></i>
                    <i class="fa-solid fa-star text-sm"></i>
                    <i class="fa-solid fa-star text-sm"></i>
                </div>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    "Le poulet fermier est exceptionnel. On sent la différence avec les produits industriels. Je recommande vivement !"
                </p>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-accent/10 rounded-full flex items-center justify-center">
                        <span class="font-serif text-accent font-bold">MD</span>
                    </div>
                    <div>
                        <span class="block font-semibold text-gray-800">Moussa D.</span>
                        <span class="text-sm text-gray-500">Dakar, Plateau</span>
                    </div>
                </div>
            </div>

            {{-- Testimonial 3 --}}
            <div class="bg-sand rounded-3xl p-8" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-center gap-1 text-accent mb-4">
                    <i class="fa-solid fa-star text-sm"></i>
                    <i class="fa-solid fa-star text-sm"></i>
                    <i class="fa-solid fa-star text-sm"></i>
                    <i class="fa-solid fa-star text-sm"></i>
                    <i class="fa-solid fa-star-half-stroke text-sm"></i>
                </div>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    "Service client impeccable via WhatsApp. Réponses rapides et livraison toujours dans les délais. Bravo !"
                </p>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <span class="font-serif text-green-600 font-bold">FS</span>
                    </div>
                    <div>
                        <span class="block font-semibold text-gray-800">Fatou S.</span>
                        <span class="text-sm text-gray-500">Dakar, Point E</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
