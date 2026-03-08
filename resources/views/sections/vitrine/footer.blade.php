{{-- Footer Moderne & Élégant --}}
<footer class="bg-primary pt-20 pb-8">
    <div class="container mx-auto px-6 lg:px-12">
        
        {{-- Main Footer Content --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-8 pb-16 border-b border-white/10">
            
            {{-- Brand Column --}}
            <div class="lg:col-span-1" data-aos="fade-up" data-aos-delay="0">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center">
                        <span class="font-serif text-xl text-primary font-bold">TD</span>
                    </div>
                    <div>
                        <span class="block text-lg font-serif text-white">Tolou Diapy</span>
                        <span class="block text-[10px] text-accent uppercase tracking-[0.15em]">Terroir Sénégalais</span>
                    </div>
                </div>
                <p class="text-white/60 text-sm leading-relaxed mb-6 max-w-xs">
                    On travaille avec des producteurs locaux pour vous apporter le meilleur du Sénégal. Simple, frais, direct.
                </p>
                
                {{-- Social Links --}}
                <div class="flex items-center gap-3">
                    <a href="#" class="w-10 h-10 bg-white/5 hover:bg-accent rounded-xl flex items-center justify-center text-white/70 hover:text-white transition-all duration-300">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white/5 hover:bg-accent rounded-xl flex items-center justify-center text-white/70 hover:text-white transition-all duration-300">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white/5 hover:bg-accent rounded-xl flex items-center justify-center text-white/70 hover:text-white transition-all duration-300">
                        <i class="fa-brands fa-twitter"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white/5 hover:bg-accent rounded-xl flex items-center justify-center text-white/70 hover:text-white transition-all duration-300">
                        <i class="fa-brands fa-tiktok"></i>
                    </a>
                </div>
            </div>

            {{-- Quick Links --}}
            <div data-aos="fade-up" data-aos-delay="100">
                <h5 class="text-white font-semibold mb-6">Navigation</h5>
                <ul class="space-y-3">
                    <li>
                        <a href="{{ route('vitrine') }}" class="text-white/60 hover:text-accent text-sm transition-colors duration-300 flex items-center gap-2">
                            <i class="fa-solid fa-chevron-right text-[10px] text-accent/50"></i>
                            Accueil
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('elevage') }}" class="text-white/60 hover:text-accent text-sm transition-colors duration-300 flex items-center gap-2">
                            <i class="fa-solid fa-chevron-right text-[10px] text-accent/50"></i>
                            Élevage
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('agriculture') }}" class="text-white/60 hover:text-accent text-sm transition-colors duration-300 flex items-center gap-2">
                            <i class="fa-solid fa-chevron-right text-[10px] text-accent/50"></i>
                            Agriculture
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-white/60 hover:text-accent text-sm transition-colors duration-300 flex items-center gap-2">
                            <i class="fa-solid fa-chevron-right text-[10px] text-accent/50"></i>
                            Notre Histoire
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-white/60 hover:text-accent text-sm transition-colors duration-300 flex items-center gap-2">
                            <i class="fa-solid fa-chevron-right text-[10px] text-accent/50"></i>
                            Contact
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Contact Info --}}
            <div data-aos="fade-up" data-aos-delay="200">
                <h5 class="text-white font-semibold mb-6">Contact</h5>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-white/5 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fa-solid fa-location-dot text-accent text-xs"></i>
                        </div>
                        <div>
                            <span class="text-white/60 text-sm">Pikine, Dakar</span>
                            <span class="block text-white/40 text-xs">Route des Niayes, Sénégal</span>
                        </div>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-white/5 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-phone text-accent text-xs"></i>
                        </div>
                        <a href="tel:+221708249559" class="text-white/60 hover:text-accent text-sm transition-colors">
                            +221 77 406 58 68
                        </a>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-white/5 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-envelope text-accent text-xs"></i>
                        </div>
                        <a href="mailto:contact@toloudiapy.com" class="text-white/60 hover:text-accent text-sm transition-colors">
                            contact@toloudiapy.com
                        </a>
                    </li>
                </ul>

                {{-- WhatsApp CTA --}}
                <a href="https://wa.me/221708249559" target="_blank" 
                   class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium mt-6 transition-all duration-300">
                    <i class="fa-brands fa-whatsapp text-lg"></i>
                    Discuter sur WhatsApp
                </a>
            </div>

            {{-- Légal --}}
            <div data-aos="fade-up" data-aos-delay="300">
                <h5 class="text-white font-semibold mb-6">Légal</h5>
                <ul class="space-y-3">
                    <li>
                        <a href="#" class="text-white/60 hover:text-accent text-sm transition-colors duration-300">
                            Mentions Légales
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-white/60 hover:text-accent text-sm transition-colors duration-300">
                            Politique de Confidentialité
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-white/60 hover:text-accent text-sm transition-colors duration-300">
                            Conditions Générales
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-white/60 hover:text-accent text-sm transition-colors duration-300">
                            Livraisons & Retours
                        </a>
                    </li>
                </ul>

                {{-- Payment Methods --}}
                <div class="mt-6">
                    <span class="text-white/40 text-xs uppercase tracking-wider block mb-3">Paiements acceptés</span>
                    <div class="flex items-center gap-2">
                        <div class="w-12 h-8 bg-white/10 rounded flex items-center justify-center">
                            <i class="fa-solid fa-money-bill text-white/60 text-xs"></i>
                        </div>
                        <div class="w-12 h-8 bg-white/10 rounded flex items-center justify-center">
                            <span class="text-white/60 text-[10px] font-bold">OM</span>
                        </div>
                        <div class="w-12 h-8 bg-white/10 rounded flex items-center justify-center">
                            <span class="text-white/60 text-[10px] font-bold">Wave</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom Bar --}}
        <div class="pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-white/40 text-sm">
                &copy; {{ date('Y') }} Tolou Diapy. Fièrement cultivé au Sénégal.
            </p>
            <div class="flex items-center gap-2 text-white/40 text-sm">
                <span>Conçu avec</span>
                <i class="fa-solid fa-heart text-accent text-xs"></i>
                <span>par Digital Vision</span>
            </div>
        </div>
    </div>
</footer>
