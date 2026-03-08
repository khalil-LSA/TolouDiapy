@extends('layouts.app')

@section('title', 'Contact - Tolou Diapy')

@section('content')
<!-- Hero Section Premium - Style Accueil -->
<section class="relative min-h-[90vh] flex items-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=2000" 
             class="w-full h-full object-cover scale-105" 
             alt="Contact Tolou Diapy">
        <div class="absolute inset-0 bg-gradient-to-br from-primary/95 via-primary/85 to-green-800/90"></div>
    </div>

    <!-- Éléments décoratifs - identiques à l'accueil -->
    <div class="absolute top-20 right-20 w-72 h-72 bg-accent/20 rounded-full blur-3xl animate-pulse hidden lg:block"></div>
    <div class="absolute bottom-20 left-10 w-64 h-64 bg-white/10 rounded-full blur-2xl"></div>

    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Contenu texte - style accueil -->
            <div class="text-white max-w-xl" data-aos="fade-right" data-aos-duration="800">
                <!-- Badge avec pulse -->
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full border border-white/20 mb-8">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                    </span>
                    <span class="text-sm font-medium tracking-wide">Disponible maintenant</span>
                </div>

                <!-- Titre avec accent italic - style accueil -->
                <h1 class="font-serif text-5xl md:text-6xl lg:text-7xl leading-[1.05] mb-6">
                    Une question ?
                    <span class="text-accent italic">Écrivez-nous</span>
                </h1>

                <p class="text-lg md:text-xl text-white/80 leading-relaxed mb-8">
                    On répond vite, promis. Que ce soit pour une commande, une info sur un produit ou juste dire bonjour.
                </p>

                <!-- Boutons CTA - style accueil -->
                <div class="flex flex-wrap gap-4 mb-10">
                    <a href="https://wa.me/221708249559" target="_blank" 
                       class="group inline-flex items-center gap-3 px-8 py-4 bg-accent hover:bg-accent/90 text-white rounded-full font-semibold transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                        <i class="fab fa-whatsapp text-xl"></i>
                        WhatsApp
                        <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="tel:+221708249559" 
                       class="inline-flex items-center gap-3 px-8 py-4 bg-white/10 backdrop-blur-sm hover:bg-white/20 text-white rounded-full font-semibold border border-white/20 transition-all duration-300">
                        <i class="fa-solid fa-phone"></i>
                        Appeler
                    </a>
                </div>

                <!-- Stats - style accueil avec diviseurs -->
                <div class="flex items-center gap-6 pt-8 border-t border-white/10">
                    <div class="text-center">
                        <span class="block text-3xl font-bold text-accent">Rapide</span>
                        <span class="text-xs text-white/60 uppercase tracking-wider">Réponse en -2h</span>
                    </div>
                    <div class="w-px h-12 bg-white/20"></div>
                    <div class="text-center">
                        <span class="block text-3xl font-bold text-accent">7j/7</span>
                        <span class="text-xs text-white/60 uppercase tracking-wider">Même le weekend</span>
                    </div>
                    <div class="w-px h-12 bg-white/20"></div>
                    <div class="text-center">
                        <span class="block text-3xl font-bold text-accent">WhatsApp</span>
                        <span class="text-xs text-white/60 uppercase tracking-wider">Le plus simple</span>
                    </div>
                </div>
            </div>

            <!-- Carte flottante - style accueil avec 3 features -->
            <div class="hidden lg:block relative" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                <div class="bg-white/95 backdrop-blur-xl rounded-3xl p-8 shadow-2xl max-w-sm ml-auto animate-float">
                    <h3 class="font-serif text-2xl text-primary mb-6 text-center">Nous Contacter</h3>
                    
                    <div class="space-y-4">
                        <!-- Feature 1 - WhatsApp -->
                        <a href="https://wa.me/221708249559" target="_blank" 
                           class="group flex items-center gap-4 p-4 bg-sand rounded-xl hover:bg-accent/10 transition-colors">
                            <div class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center text-white flex-shrink-0 group-hover:scale-110 transition-transform">
                                <i class="fab fa-whatsapp text-xl"></i>
                            </div>
                            <div>
                                <span class="block font-semibold text-primary">WhatsApp</span>
                                <span class="text-sm text-gray-600">Réponse instantanée</span>
                            </div>
                            <i class="fa-solid fa-arrow-right ml-auto text-gray-400 group-hover:text-accent group-hover:translate-x-1 transition-all"></i>
                        </a>

                        <!-- Feature 2 - Téléphone -->
                        <a href="tel:+221708249559" 
                           class="group flex items-center gap-4 p-4 bg-sand rounded-xl hover:bg-accent/10 transition-colors">
                            <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center text-white flex-shrink-0 group-hover:scale-110 transition-transform">
                                <i class="fa-solid fa-phone text-lg"></i>
                            </div>
                            <div>
                                <span class="block font-semibold text-primary">Téléphone</span>
                                <span class="text-sm text-gray-600">+221 70 824 95 59</span>
                            </div>
                            <i class="fa-solid fa-arrow-right ml-auto text-gray-400 group-hover:text-accent group-hover:translate-x-1 transition-all"></i>
                        </a>

                        <!-- Feature 3 - Email -->
                        <a href="mailto:contact@toloudiapy.sn" 
                           class="group flex items-center gap-4 p-4 bg-sand rounded-xl hover:bg-accent/10 transition-colors">
                            <div class="w-12 h-12 bg-accent rounded-xl flex items-center justify-center text-white flex-shrink-0 group-hover:scale-110 transition-transform">
                                <i class="fa-solid fa-envelope text-lg"></i>
                            </div>
                            <div>
                                <span class="block font-semibold text-primary">Email</span>
                                <span class="text-sm text-gray-600">Réponse sous 24h</span>
                            </div>
                            <i class="fa-solid fa-arrow-right ml-auto text-gray-400 group-hover:text-accent group-hover:translate-x-1 transition-all"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll indicator - style accueil -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
        <a href="#contact-section" class="w-10 h-10 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center text-white hover:bg-white/20 transition-colors">
            <i class="fa-solid fa-chevron-down text-sm"></i>
        </a>
    </div>
</section>

<!-- Section Moyens de Contact -->
<section id="contact-section" class="py-24 bg-gradient-to-b from-sand via-white to-cream relative overflow-hidden">
    <!-- Décoration -->
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-primary/5 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-accent/10 rounded-full translate-y-1/2 -translate-x-1/2 blur-3xl"></div>

    <div class="container mx-auto px-4 relative z-10">
        <!-- Header -->
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="inline-block px-4 py-2 bg-primary/10 text-primary rounded-full text-sm font-semibold uppercase tracking-wider mb-4">
                <i class="fa-solid fa-phone-volume mr-2"></i>Nous joindre
            </span>
            <h2 class="font-serif text-4xl md:text-5xl lg:text-6xl text-primary font-bold mb-4">
                On est là pour <span class="text-accent italic">vous</span>
            </h2>
            <p class="text-gray-500 text-lg max-w-2xl mx-auto">
                WhatsApp, téléphone, email… comme vous préférez !
            </p>
        </div>

        <!-- Grille de cartes de contact -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-20">
            <!-- WhatsApp -->
            <a href="https://wa.me/221708249559" target="_blank" 
               class="group relative bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 border border-gray-100 hover:border-green-200 overflow-hidden"
               data-aos="fade-up" data-aos-delay="0">
                <div class="absolute top-0 right-0 w-32 h-32 bg-green-500/10 rounded-full -translate-y-1/2 translate-x-1/2 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg mb-6 group-hover:scale-110 group-hover:-rotate-6 transition-all duration-300">
                        <i class="fab fa-whatsapp text-3xl text-white"></i>
                    </div>
                    <h3 class="font-serif text-xl text-gray-800 font-bold mb-2">WhatsApp</h3>
                    <p class="text-gray-500 text-sm mb-4">Le plus rapide</p>
                    <span class="text-green-600 font-bold text-lg block mb-4">+221 70 824 95 59</span>
                    <div class="flex items-center text-green-600 font-medium text-sm">
                        <span>Démarrer une conversation</span>
                        <i class="fa-solid fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                    </div>
                </div>
            </a>

            <!-- Téléphone -->
            <a href="tel:+221708249559" 
               class="group relative bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 border border-gray-100 hover:border-primary/30 overflow-hidden"
               data-aos="fade-up" data-aos-delay="100">
                <div class="absolute top-0 right-0 w-32 h-32 bg-primary/10 rounded-full -translate-y-1/2 translate-x-1/2 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary to-green-700 rounded-2xl flex items-center justify-center shadow-lg mb-6 group-hover:scale-110 group-hover:-rotate-6 transition-all duration-300">
                        <i class="fa-solid fa-phone text-2xl text-white"></i>
                    </div>
                    <h3 class="font-serif text-xl text-gray-800 font-bold mb-2">Téléphone</h3>
                    <p class="text-gray-500 text-sm mb-4">Lun - Sam : 8h - 20h</p>
                    <span class="text-primary font-bold text-lg block mb-4">+221 70 824 95 59</span>
                    <div class="flex items-center text-primary font-medium text-sm">
                        <span>Appeler maintenant</span>
                        <i class="fa-solid fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                    </div>
                </div>
            </a>

            <!-- Email -->
            <a href="mailto:contact@touludiapy.sn" 
               class="group relative bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 border border-gray-100 hover:border-accent/30 overflow-hidden"
               data-aos="fade-up" data-aos-delay="200">
                <div class="absolute top-0 right-0 w-32 h-32 bg-accent/10 rounded-full -translate-y-1/2 translate-x-1/2 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-gradient-to-br from-accent to-orange-500 rounded-2xl flex items-center justify-center shadow-lg mb-6 group-hover:scale-110 group-hover:-rotate-6 transition-all duration-300">
                        <i class="fa-solid fa-envelope text-2xl text-white"></i>
                    </div>
                    <h3 class="font-serif text-xl text-gray-800 font-bold mb-2">Email</h3>
                    <p class="text-gray-500 text-sm mb-4">Réponse sous 24h</p>
                    <span class="text-accent font-bold block mb-4">contact@touludiapy.sn</span>
                    <div class="flex items-center text-accent font-medium text-sm">
                        <span>Envoyer un email</span>
                        <i class="fa-solid fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                    </div>
                </div>
            </a>

            <!-- Localisation -->
            <div class="group relative bg-white rounded-3xl p-8 shadow-lg border border-gray-100 overflow-hidden"
                 data-aos="fade-up" data-aos-delay="300">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg mb-6">
                        <i class="fa-solid fa-location-dot text-2xl text-white"></i>
                    </div>
                    <h3 class="font-serif text-xl text-gray-800 font-bold mb-2">Adresse</h3>
                    <p class="text-gray-500 text-sm mb-4">Notre siège</p>
                    <span class="text-gray-700 font-bold block mb-4">Dakar, Sénégal</span>
                    <div class="flex items-center text-blue-600 font-medium text-sm">
                        <i class="fa-solid fa-map-pin mr-2"></i>
                        <span>Voir sur la carte</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Formulaire + Info -->
        <div class="grid lg:grid-cols-5 gap-12 items-start">
            <!-- Formulaire -->
            <div class="lg:col-span-3" data-aos="fade-right">
                <div class="bg-white rounded-[2rem] shadow-2xl p-8 lg:p-12 border border-gray-100 relative overflow-hidden">
                    <!-- Décoration -->
                    <div class="absolute top-0 right-0 w-64 h-64 bg-primary/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                    
                    <div class="relative z-10">
                        <div class="flex items-center gap-4 mb-10">
                            <div class="w-16 h-16 bg-gradient-to-br from-primary to-green-600 rounded-2xl flex items-center justify-center shadow-lg">
                                <i class="fa-solid fa-paper-plane text-2xl text-white"></i>
                            </div>
                            <div>
                                <h3 class="font-serif text-2xl md:text-3xl text-primary font-bold">Écrivez-nous</h3>
                                <p class="text-gray-500">On vous répond vite, promis !</p>
                            </div>
                        </div>

                        <form action="#" method="POST" class="space-y-6">
                            @csrf
                            
                            <div class="grid md:grid-cols-2 gap-6">
                                <!-- Nom -->
                                <div class="group">
                                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-user text-primary mr-2"></i>Nom complet
                                    </label>
                                    <input type="text" id="name" name="name" required
                                           class="w-full px-5 py-4 bg-sand/30 border-2 border-transparent rounded-xl focus:bg-white focus:border-primary focus:shadow-lg transition-all duration-300 outline-none"
                                           placeholder="Votre nom">
                                </div>

                                <!-- Email -->
                                <div class="group">
                                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-envelope text-primary mr-2"></i>Email
                                    </label>
                                    <input type="email" id="email" name="email" required
                                           class="w-full px-5 py-4 bg-sand/30 border-2 border-transparent rounded-xl focus:bg-white focus:border-primary focus:shadow-lg transition-all duration-300 outline-none"
                                           placeholder="votre@email.com">
                                </div>
                            </div>

                            <div class="grid md:grid-cols-2 gap-6">
                                <!-- Téléphone -->
                                <div class="group">
                                    <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-phone text-primary mr-2"></i>Téléphone
                                    </label>
                                    <input type="tel" id="phone" name="phone"
                                           class="w-full px-5 py-4 bg-sand/30 border-2 border-transparent rounded-xl focus:bg-white focus:border-primary focus:shadow-lg transition-all duration-300 outline-none"
                                           placeholder="+221 XX XXX XX XX">
                                </div>

                                <!-- Sujet -->
                                <div class="group">
                                    <label for="subject" class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fa-solid fa-tag text-primary mr-2"></i>Sujet
                                    </label>
                                    <select id="subject" name="subject" required
                                            class="w-full px-5 py-4 bg-sand/30 border-2 border-transparent rounded-xl focus:bg-white focus:border-primary focus:shadow-lg transition-all duration-300 outline-none appearance-none cursor-pointer">
                                        <option value="">Sélectionnez...</option>
                                        <option value="commande">🛒 Passer une commande</option>
                                        <option value="information">ℹ️ Demande d'information</option>
                                        <option value="reclamation">⚠️ Réclamation</option>
                                        <option value="partenariat">🤝 Partenariat</option>
                                        <option value="autre">💬 Autre</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Message -->
                            <div class="group">
                                <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fa-solid fa-message text-primary mr-2"></i>Votre message
                                </label>
                                <textarea id="message" name="message" rows="5" required
                                          class="w-full px-5 py-4 bg-sand/30 border-2 border-transparent rounded-xl focus:bg-white focus:border-primary focus:shadow-lg transition-all duration-300 outline-none resize-none"
                                          placeholder="Décrivez votre demande en détail..."></textarea>
                            </div>

                            <!-- Bouton -->
                            <button type="submit"
                                    class="w-full py-5 bg-gradient-to-r from-primary via-green-600 to-primary bg-size-200 bg-pos-0 hover:bg-pos-100 text-white rounded-xl font-bold text-lg shadow-lg hover:shadow-xl hover:shadow-primary/30 transition-all duration-500 flex items-center justify-center gap-3 group">
                                <span>Envoyer le message</span>
                                <i class="fa-solid fa-paper-plane group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Infos complémentaires -->
            <div class="lg:col-span-2 space-y-6" data-aos="fade-left">
                <!-- Horaires -->
                <div class="bg-gradient-to-br from-primary to-green-700 rounded-3xl p-8 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fa-solid fa-clock text-2xl"></i>
                        </div>
                        <h3 class="font-serif text-2xl font-bold mb-4">Horaires d'ouverture</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center py-2 border-b border-white/20">
                                <span class="text-white/80">Lundi - Vendredi</span>
                                <span class="font-bold">8h - 20h</span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-white/20">
                                <span class="text-white/80">Samedi</span>
                                <span class="font-bold">8h - 18h</span>
                            </div>
                            <div class="flex justify-between items-center py-2">
                                <span class="text-white/80">Dimanche</span>
                                <span class="font-bold text-accent">WhatsApp uniquement</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Engagement -->
                <div class="bg-white rounded-3xl p-8 shadow-lg border border-gray-100">
                    <div class="w-14 h-14 bg-accent/10 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fa-solid fa-shield-check text-2xl text-accent"></i>
                    </div>
                    <h3 class="font-serif text-xl text-primary font-bold mb-4">Ce qu'on vous garantit</h3>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-gray-600">
                            <i class="fa-solid fa-check text-green-500"></i>
                            <span>Réponse en moins de 24h</span>
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <i class="fa-solid fa-check text-green-500"></i>
                            <span>Conseils personnalisés</span>
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <i class="fa-solid fa-check text-green-500"></i>
                            <span>Pas content ? On rembourse</span>
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <i class="fa-solid fa-check text-green-500"></i>
                            <span>WhatsApp même le dimanche</span>
                        </li>
                    </ul>
                </div>

                <!-- Réseaux sociaux -->
                <div class="bg-sand rounded-3xl p-8">
                    <h3 class="font-serif text-xl text-primary font-bold mb-6">Suivez-nous</h3>
                    <div class="flex gap-4">
                        <a href="#" class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-gray-600 hover:bg-blue-600 hover:text-white shadow-md hover:shadow-lg transition-all duration-300">
                            <i class="fab fa-facebook-f text-xl"></i>
                        </a>
                        <a href="#" class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-gray-600 hover:bg-gradient-to-br hover:from-purple-600 hover:to-pink-500 hover:text-white shadow-md hover:shadow-lg transition-all duration-300">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                        <a href="#" class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-gray-600 hover:bg-blue-400 hover:text-white shadow-md hover:shadow-lg transition-all duration-300">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="#" class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-gray-600 hover:bg-red-600 hover:text-white shadow-md hover:shadow-lg transition-all duration-300">
                            <i class="fab fa-youtube text-xl"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section FAQ -->
<section class="py-24 bg-gradient-to-b from-cream via-white to-sand relative overflow-hidden">
    <div class="absolute top-1/2 left-0 w-96 h-96 bg-primary/5 rounded-full -translate-x-1/2 blur-3xl"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <!-- Image / Illustration -->
            <div class="hidden lg:block" data-aos="fade-right">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=600" 
                         alt="Support client" 
                         class="rounded-3xl shadow-2xl w-full h-[500px] object-cover">
                    
                    <!-- Carte flottante -->
                    <div class="absolute -bottom-8 -right-8 bg-white rounded-2xl p-6 shadow-xl max-w-xs animate-float">
                        <div class="flex items-center gap-4 mb-3">
                            <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center">
                                <i class="fa-solid fa-headset text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-800">On vous écoute</p>
                                <p class="text-sm text-gray-500">Des vraies personnes !</p>
                            </div>
                        </div>
                        <div class="flex gap-1">
                            <i class="fa-solid fa-star text-yellow-400"></i>
                            <i class="fa-solid fa-star text-yellow-400"></i>
                            <i class="fa-solid fa-star text-yellow-400"></i>
                            <i class="fa-solid fa-star text-yellow-400"></i>
                            <i class="fa-solid fa-star text-yellow-400"></i>
                            <span class="text-sm text-gray-500 ml-2">200+ clients contents</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FAQ -->
            <div data-aos="fade-left">
                <span class="inline-block px-4 py-2 bg-accent/10 text-accent rounded-full text-sm font-semibold uppercase tracking-wider mb-4">FAQ</span>
                <h2 class="font-serif text-4xl md:text-5xl text-primary font-bold mb-6">
                    Questions <span class="text-accent italic">fréquentes</span>
                </h2>
                <p class="text-gray-500 text-lg mb-10">
                    Retrouvez rapidement les réponses à vos questions
                </p>

                <div class="space-y-4">
                    <!-- Question 1 -->
                    <details class="group bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100 hover:border-primary/20 transition-colors">
                        <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                            <span class="font-semibold text-gray-800 flex items-center gap-3 pr-4">
                                <span class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center text-primary flex-shrink-0">
                                    <i class="fa-solid fa-shopping-cart text-sm"></i>
                                </span>
                                Comment passer commande ?
                            </span>
                            <div class="w-8 h-8 bg-sand rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-plus text-primary text-sm group-open:hidden"></i>
                                <i class="fa-solid fa-minus text-primary text-sm hidden group-open:block"></i>
                            </div>
                        </summary>
                        <div class="px-6 pb-6 text-gray-600 border-t border-gray-100 pt-4">
                            <p>Vous pouvez passer commande via notre <strong>boutique en ligne</strong>, ou nous contacter directement sur <strong>WhatsApp</strong> au +221 70 824 95 59 pour une commande rapide et personnalisée.</p>
                        </div>
                    </details>

                    <!-- Question 2 -->
                    <details class="group bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100 hover:border-primary/20 transition-colors">
                        <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                            <span class="font-semibold text-gray-800 flex items-center gap-3 pr-4">
                                <span class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center text-primary flex-shrink-0">
                                    <i class="fa-solid fa-truck text-sm"></i>
                                </span>
                                Quels sont les délais de livraison ?
                            </span>
                            <div class="w-8 h-8 bg-sand rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-plus text-primary text-sm group-open:hidden"></i>
                                <i class="fa-solid fa-minus text-primary text-sm hidden group-open:block"></i>
                            </div>
                        </summary>
                        <div class="px-6 pb-6 text-gray-600 border-t border-gray-100 pt-4">
                            <p>Nous livrons sous <strong>24 heures</strong> dans tout Dakar et sa banlieue. Pour les autres régions, le délai varie entre 2 et 5 jours ouvrables.</p>
                        </div>
                    </details>

                    <!-- Question 3 -->
                    <details class="group bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100 hover:border-primary/20 transition-colors">
                        <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                            <span class="font-semibold text-gray-800 flex items-center gap-3 pr-4">
                                <span class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center text-primary flex-shrink-0">
                                    <i class="fa-solid fa-credit-card text-sm"></i>
                                </span>
                                Quels modes de paiement acceptez-vous ?
                            </span>
                            <div class="w-8 h-8 bg-sand rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-plus text-primary text-sm group-open:hidden"></i>
                                <i class="fa-solid fa-minus text-primary text-sm hidden group-open:block"></i>
                            </div>
                        </summary>
                        <div class="px-6 pb-6 text-gray-600 border-t border-gray-100 pt-4">
                            <p>Nous acceptons le <strong>paiement à la livraison</strong>, ainsi que les transferts <strong>Orange Money</strong>, <strong>Wave</strong>, et <strong>Free Money</strong>.</p>
                        </div>
                    </details>

                    <!-- Question 4 -->
                    <details class="group bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100 hover:border-primary/20 transition-colors">
                        <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                            <span class="font-semibold text-gray-800 flex items-center gap-3 pr-4">
                                <span class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center text-primary flex-shrink-0">
                                    <i class="fa-solid fa-leaf text-sm"></i>
                                </span>
                                Vos produits sont-ils vraiment frais ?
                            </span>
                            <div class="w-8 h-8 bg-sand rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-plus text-primary text-sm group-open:hidden"></i>
                                <i class="fa-solid fa-minus text-primary text-sm hidden group-open:block"></i>
                            </div>
                        </summary>
                        <div class="px-6 pb-6 text-gray-600 border-t border-gray-100 pt-4">
                            <p>Absolument ! Tous nos produits proviennent de nos fermes locales. Fruits et légumes récoltés le jour même, viandes issues d'un <strong>abattage contrôlé quotidien</strong>.</p>
                        </div>
                    </details>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA WhatsApp Final -->
<section class="py-24 bg-gradient-to-br from-green-600 via-green-700 to-primary relative overflow-hidden">
    <!-- Éléments décoratifs -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-accent/10 rounded-full translate-y-1/2 -translate-x-1/2 blur-3xl"></div>
    
    <!-- Cercles décoratifs -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[900px] h-[900px] border border-white/5 rounded-full"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] border border-white/5 rounded-full"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] border border-white/5 rounded-full"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl mx-auto text-center">
            <!-- Badge -->
            <div class="inline-flex items-center gap-3 px-6 py-3 bg-white/10 backdrop-blur-md rounded-full border border-white/20 mb-8" data-aos="fade-up">
                <span class="relative flex h-4 w-4">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-4 w-4 bg-green-400"></span>
                </span>
                <span class="text-white font-medium">On est là maintenant</span>
            </div>
            
            <h2 class="font-serif text-4xl md:text-5xl lg:text-6xl text-white mb-6" data-aos="fade-up" data-aos-delay="100">
                Vous préférez <span class="text-accent italic">discuter</span> ?
            </h2>
            
            <p class="text-xl text-white/80 mb-12 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="200">
                Pas de souci ! On répond vite sur WhatsApp, même pour une simple question.
            </p>
            
            <!-- Boutons -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4" data-aos="fade-up" data-aos-delay="300">
                <a href="https://wa.me/221708249559?text=Bonjour%20Tolou%20Diapy,%20j'ai%20une%20question" 
                   target="_blank"
                   class="group inline-flex items-center gap-4 px-10 py-5 bg-white text-green-600 rounded-2xl font-bold text-lg hover:bg-cream hover:scale-105 transition-all duration-300 shadow-2xl">
                    <i class="fab fa-whatsapp text-3xl group-hover:animate-bounce"></i>
                    <span>Discuter sur WhatsApp</span>
                    <i class="fa-solid fa-arrow-right group-hover:translate-x-2 transition-transform"></i>
                </a>
                
                <a href="tel:+221708249559"
                   class="inline-flex items-center gap-3 px-8 py-5 bg-white/10 backdrop-blur-sm text-white rounded-2xl font-semibold border border-white/20 hover:bg-white/20 transition-all">
                    <i class="fa-solid fa-phone"></i>
                    <span>Appeler directement</span>
                </a>
            </div>
            
            <!-- Badges de confiance -->
            <div class="mt-12 flex flex-wrap items-center justify-center gap-8 text-white/60" data-aos="fade-up" data-aos-delay="400">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-bolt text-yellow-400"></i>
                    <span class="text-sm">Réponse rapide</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-headset text-green-400"></i>
                    <span class="text-sm">Même le dimanche</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-heart text-red-400"></i>
                    <span class="text-sm">On aime nos clients</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-shield-check text-blue-400"></i>
                    <span class="text-sm">Pas de bot, des humains</span>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .bg-size-200 { background-size: 200% 100%; }
    .bg-pos-0 { background-position: 0% 0%; }
    .bg-pos-100 { background-position: 100% 0%; }
</style>
@endsection
