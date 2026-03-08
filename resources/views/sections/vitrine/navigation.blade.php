{{-- Navigation Moderne & Élégante --}}
<nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-500" id="navbar">
    <div class="absolute inset-0 bg-white/0 backdrop-blur-0 transition-all duration-500" id="nav-bg"></div>
    
    <div class="container mx-auto px-6 lg:px-12 relative">
        <div class="flex items-center justify-between h-20">
            
            {{-- Logo --}}
            <a href="{{ route('vitrine') }}" class="flex items-center gap-3 group" data-aos="fade-right" data-aos-duration="600">
                <div class="relative">
                    <div class="w-12 h-12 bg-primary rounded-2xl flex items-center justify-center text-white font-serif text-xl shadow-lg group-hover:shadow-xl transition-shadow duration-300 group-hover:rotate-3">
                        TD
                    </div>
                    <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-accent rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="hidden sm:block">
                    <span class="block text-lg font-serif text-primary tracking-wide">Tolou Diapy</span>
                    <span class="block text-[10px] text-accent uppercase tracking-[0.2em] -mt-0.5">Terroir Sénégalais</span>
                </div>
            </a>

            {{-- Menu Desktop --}}
            <div class="hidden lg:flex items-center gap-1" data-aos="fade-down" data-aos-duration="600" data-aos-delay="100">
                <a href="{{ route('vitrine') }}" 
                   class="relative px-5 py-2 text-sm font-medium transition-colors duration-300 {{ request()->routeIs('vitrine') ? 'text-accent' : 'text-gray-600 hover:text-primary' }}">
                    Accueil
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-1 h-1 rounded-full bg-accent {{ request()->routeIs('vitrine') ? 'opacity-100' : 'opacity-0' }} transition-opacity"></span>
                </a>
                
                {{-- Dropdown Élevage --}}
                <div class="relative group">
                    <a href="{{ route('elevage') }}" 
                       class="flex items-center gap-1.5 px-5 py-2 text-sm font-medium transition-colors duration-300 {{ request()->routeIs('elevage') ? 'text-accent' : 'text-gray-600 hover:text-primary' }}">
                        Élevage
                        <i class="fa-solid fa-chevron-down text-[9px] transition-transform duration-300 group-hover:-rotate-180"></i>
                    </a>
                    <div class="absolute top-full left-0 pt-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                        <div class="bg-white rounded-2xl shadow-2xl border border-gray-100/50 py-3 w-56 overflow-hidden">
                            <a href="#" class="flex items-center gap-3 px-5 py-3 text-sm text-gray-600 hover:text-primary hover:bg-sand/50 transition-all duration-200">
                                <span class="w-8 h-8 bg-accent/10 rounded-lg flex items-center justify-center text-accent">
                                    <i class="fa-solid fa-cow text-xs"></i>
                                </span>
                                Boucherie
                            </a>
                            <a href="#" class="flex items-center gap-3 px-5 py-3 text-sm text-gray-600 hover:text-primary hover:bg-sand/50 transition-all duration-200">
                                <span class="w-8 h-8 bg-accent/10 rounded-lg flex items-center justify-center text-accent">
                                    <i class="fa-solid fa-egg text-xs"></i>
                                </span>
                                Volailles
                            </a>
                            <a href="#" class="flex items-center gap-3 px-5 py-3 text-sm text-gray-600 hover:text-primary hover:bg-sand/50 transition-all duration-200">
                                <span class="w-8 h-8 bg-accent/10 rounded-lg flex items-center justify-center text-accent">
                                    <i class="fa-solid fa-cheese text-xs"></i>
                                </span>
                                Produits Laitiers
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Dropdown Agriculture --}}
                <div class="relative group">
                    <a href="{{ route('agriculture') }}" 
                       class="flex items-center gap-1.5 px-5 py-2 text-sm font-medium transition-colors duration-300 {{ request()->routeIs('agriculture') ? 'text-accent' : 'text-gray-600 hover:text-primary' }}">
                        Agriculture
                        <i class="fa-solid fa-chevron-down text-[9px] transition-transform duration-300 group-hover:-rotate-180"></i>
                    </a>
                    <div class="absolute top-full left-0 pt-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                        <div class="bg-white rounded-2xl shadow-2xl border border-gray-100/50 py-3 w-56 overflow-hidden">
                            <a href="#" class="flex items-center gap-3 px-5 py-3 text-sm text-gray-600 hover:text-primary hover:bg-sand/50 transition-all duration-200">
                                <span class="w-8 h-8 bg-primary/10 rounded-lg flex items-center justify-center text-primary">
                                    <i class="fa-solid fa-carrot text-xs"></i>
                                </span>
                                Légumes Frais
                            </a>
                            <a href="#" class="flex items-center gap-3 px-5 py-3 text-sm text-gray-600 hover:text-primary hover:bg-sand/50 transition-all duration-200">
                                <span class="w-8 h-8 bg-primary/10 rounded-lg flex items-center justify-center text-primary">
                                    <i class="fa-solid fa-apple-whole text-xs"></i>
                                </span>
                                Fruits de Saison
                            </a>
                            <a href="#" class="flex items-center gap-3 px-5 py-3 text-sm text-gray-600 hover:text-primary hover:bg-sand/50 transition-all duration-200">
                                <span class="w-8 h-8 bg-primary/10 rounded-lg flex items-center justify-center text-primary">
                                    <i class="fa-solid fa-pepper-hot text-xs"></i>
                                </span>
                                Agriculture de plantation
                            </a>
                        </div>
                    </div>
                </div>

                <a href="{{ route('boutique') }}" class="px-5 py-2 text-sm font-medium transition-colors duration-300 {{ request()->routeIs('boutique') ? 'text-accent' : 'text-gray-600 hover:text-primary' }}">
                    <i class="fa-solid fa-store mr-1.5"></i>Boutique
                </a>

                <a href="{{ route('contact') }}" class="px-5 py-2 text-sm font-medium transition-colors duration-300 {{ request()->routeIs('contact') ? 'text-accent' : 'text-gray-600 hover:text-primary' }}">
                    <i class="fa-solid fa-envelope mr-1.5"></i>Contact
                </a>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3" data-aos="fade-left" data-aos-duration="600">
                {{-- Cart --}}
                <a href="{{ route('panier.index') }}" class="relative w-11 h-11 rounded-xl bg-sand hover:bg-primary/5 flex items-center justify-center text-gray-600 hover:text-primary transition-all duration-300 group">
                    <i class="fa-solid fa-bag-shopping text-lg"></i>
                    @php $cartCount = count(session()->get('panier', [])); @endphp
                    <span class="cart-count absolute -top-1 -right-1 w-5 h-5 bg-accent text-white text-[10px] font-bold rounded-full flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform {{ $cartCount > 0 ? '' : 'hidden' }}">{{ $cartCount }}</span>
                </a>

                {{-- CTA Button --}}
                <a href="/login" class="hidden sm:flex items-center gap-2 bg-primary hover:bg-primary-light text-white px-6 py-3 rounded-xl text-sm font-medium transition-all duration-300 btn-shine">
                    <i class="fa-regular fa-user"></i>
                    <span>Connexion</span>
                </a>

                {{-- Mobile Menu Toggle --}}
                <button class="lg:hidden w-11 h-11 rounded-xl bg-primary/5 flex items-center justify-center text-primary" onclick="toggleMobileMenu()">
                    <i class="fa-solid fa-bars text-lg" id="menu-icon"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div class="lg:hidden fixed inset-0 top-20 bg-white z-40 transform translate-x-full transition-transform duration-500 ease-out" id="mobile-menu">
        <div class="container mx-auto px-6 py-8">
            <div class="space-y-1">
                <a href="{{ route('vitrine') }}" class="block px-4 py-4 text-lg font-medium text-gray-800 hover:text-accent hover:bg-sand/50 rounded-xl transition-all">Accueil</a>
                <a href="{{ route('elevage') }}" class="block px-4 py-4 text-lg font-medium text-gray-800 hover:text-accent hover:bg-sand/50 rounded-xl transition-all">Élevage</a>
                <a href="{{ route('agriculture') }}" class="block px-4 py-4 text-lg font-medium text-gray-800 hover:text-accent hover:bg-sand/50 rounded-xl transition-all">Agriculture</a>
                <a href="{{ route('boutique') }}" class="block px-4 py-4 text-lg font-medium text-gray-800 hover:text-accent hover:bg-sand/50 rounded-xl transition-all">
                    <i class="fa-solid fa-store mr-2"></i>Boutique
                </a>
                <a href="{{ route('contact') }}" class="block px-4 py-4 text-lg font-medium text-gray-800 hover:text-accent hover:bg-sand/50 rounded-xl transition-all">
                    <i class="fa-solid fa-envelope mr-2"></i>Contact
                </a>
            </div>
            <div class="mt-8 pt-8 border-t border-gray-100">
                <a href="/login" class="flex items-center justify-center gap-2 bg-primary text-white py-4 rounded-xl font-medium">
                    <i class="fa-regular fa-user"></i> Se connecter
                </a>
            </div>
        </div>
    </div>
</nav>

{{-- Spacer for fixed nav --}}
<div class="h-20"></div>

<script>
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('navbar');
        const navBg = document.getElementById('nav-bg');
        if (window.scrollY > 50) {
            navBg.classList.add('bg-white/95', 'backdrop-blur-xl', 'shadow-sm');
            navBg.classList.remove('bg-white/0', 'backdrop-blur-0');
        } else {
            navBg.classList.remove('bg-white/95', 'backdrop-blur-xl', 'shadow-sm');
            navBg.classList.add('bg-white/0', 'backdrop-blur-0');
        }
    });

    // Mobile menu toggle
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        const icon = document.getElementById('menu-icon');
        menu.classList.toggle('translate-x-full');
        menu.classList.toggle('translate-x-0');
        icon.classList.toggle('fa-bars');
        icon.classList.toggle('fa-xmark');
    }
</script>
