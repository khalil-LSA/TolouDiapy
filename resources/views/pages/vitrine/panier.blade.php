@extends('layouts.app')

@section('content')

{{-- Navigation --}}
@include('sections.vitrine.navigation')

{{-- Hero Section Panier --}}
<section class="relative pt-32 pb-16 bg-gradient-to-b from-primary/5 to-white">
    <div class="container mx-auto px-6 lg:px-12">
        <div class="text-center" data-aos="fade-up">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-primary/10 rounded-full mb-6">
                <i class="fa-solid fa-shopping-cart text-primary"></i>
                <span class="text-sm font-medium text-primary">Mon Panier</span>
            </div>
            <h1 class="font-serif text-4xl md:text-5xl text-primary mb-4">Votre Panier</h1>
            <p class="text-gray-500">Vérifiez vos articles avant de passer commande</p>
        </div>
    </div>
</section>

{{-- Contenu Panier --}}
<section class="py-16 bg-white">
    <div class="container mx-auto px-6 lg:px-12">
        
        @if(count($panier) > 0)
        <div class="grid lg:grid-cols-3 gap-8">
            {{-- Liste des produits --}}
            <div class="lg:col-span-2 space-y-4" id="panier-items">
                @foreach($panier as $id => $item)
                <div class="panier-item flex flex-col sm:flex-row gap-4 bg-sand rounded-2xl p-4 sm:p-6" data-id="{{ $id }}" data-aos="fade-up">
                    {{-- Image --}}
                    <div class="w-full sm:w-32 h-32 rounded-xl overflow-hidden flex-shrink-0">
                        <img src="{{ $item['image'] ?? 'https://images.unsplash.com/photo-1560493676-04071c5f467b?w=200' }}" 
                             class="w-full h-full object-cover" 
                             alt="{{ $item['nom'] }}">
                    </div>
                    
                    {{-- Détails --}}
                    <div class="flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-serif text-xl text-primary mb-1">{{ $item['nom'] }}</h3>
                            <p class="text-accent font-bold">{{ number_format($item['prix'], 0, ',', '.') }} F</p>
                        </div>
                        
                        {{-- Quantité --}}
                        <div class="flex items-center justify-between mt-4">
                            <div class="flex items-center gap-3 bg-white rounded-xl px-2 py-1 border border-gray-200">
                                <button type="button" 
                                        onclick="updateQuantite({{ $id }}, -1)"
                                        class="w-8 h-8 flex items-center justify-center text-gray-500 hover:text-primary transition-colors">
                                    <i class="fa-solid fa-minus text-sm"></i>
                                </button>
                                <input type="number" 
                                       value="{{ $item['quantite'] }}" 
                                       min="1" 
                                       class="quantite-input w-12 text-center font-medium text-primary bg-transparent border-none focus:outline-none"
                                       data-id="{{ $id }}"
                                       onchange="setQuantite({{ $id }}, this.value)">
                                <button type="button"
                                        onclick="updateQuantite({{ $id }}, 1)"
                                        class="w-8 h-8 flex items-center justify-center text-gray-500 hover:text-primary transition-colors">
                                    <i class="fa-solid fa-plus text-sm"></i>
                                </button>
                            </div>
                            
                            <div class="flex items-center gap-4">
                                <span class="sous-total font-bold text-lg text-primary">
                                    {{ number_format($item['prix'] * $item['quantite'], 0, ',', '.') }} F
                                </span>
                                <button type="button"
                                        onclick="supprimerItem({{ $id }})"
                                        class="w-10 h-10 flex items-center justify-center text-red-500 hover:bg-red-50 rounded-xl transition-colors">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Récapitulatif --}}
            <div class="lg:col-span-1">
                <div class="bg-sand rounded-3xl p-6 sticky top-28" data-aos="fade-left">
                    <h3 class="font-serif text-2xl text-primary mb-6">Récapitulatif</h3>
                    
                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between text-gray-600">
                            <span>Sous-total</span>
                            <span id="sous-total-recap">{{ number_format($total, 0, ',', '.') }} F</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Livraison</span>
                            <span class="text-green-600">Gratuite</span>
                        </div>
                        <div class="h-px bg-gray-200"></div>
                        <div class="flex justify-between text-xl font-bold text-primary">
                            <span>Total</span>
                            <span id="total-recap">{{ number_format($total, 0, ',', '.') }} F</span>
                        </div>
                    </div>

                    {{-- Bouton Commander via WhatsApp --}}
                    <a href="https://wa.me/221708249559?text={{ urlencode(genererMessageWhatsApp($panier, $total)) }}" 
                       target="_blank"
                       class="w-full inline-flex items-center justify-center gap-3 bg-green-500 hover:bg-green-600 text-white px-6 py-4 rounded-2xl font-medium text-lg transition-all duration-300 mb-4">
                        <i class="fa-brands fa-whatsapp text-2xl"></i>
                        Commander via WhatsApp
                    </a>

                    {{-- Vider le panier --}}
                    <button type="button"
                            onclick="viderPanier()"
                            class="w-full inline-flex items-center justify-center gap-2 bg-white hover:bg-red-50 text-red-500 border border-red-200 px-6 py-3 rounded-xl font-medium transition-all duration-300">
                        <i class="fa-solid fa-trash"></i>
                        Vider le panier
                    </button>

                    {{-- Continuer les achats --}}
                    <a href="{{ route('vitrine') }}" 
                       class="w-full inline-flex items-center justify-center gap-2 text-gray-500 hover:text-primary mt-4 transition-colors">
                        <i class="fa-solid fa-arrow-left"></i>
                        Continuer mes achats
                    </a>
                </div>
            </div>
        </div>
        
        @else
        {{-- Panier vide --}}
        <div class="text-center py-20" data-aos="fade-up">
            <div class="w-32 h-32 bg-sand rounded-full flex items-center justify-center mx-auto mb-8">
                <i class="fa-solid fa-shopping-cart text-5xl text-gray-300"></i>
            </div>
            <h2 class="font-serif text-3xl text-primary mb-4">Votre panier est vide</h2>
            <p class="text-gray-500 mb-8 max-w-md mx-auto">
                Découvrez nos produits frais et de qualité pour remplir votre panier !
            </p>
            <a href="{{ route('vitrine') }}" 
               class="inline-flex items-center gap-3 bg-primary hover:bg-primary/90 text-white px-8 py-4 rounded-2xl font-medium transition-all duration-300">
                <i class="fa-solid fa-store"></i>
                Découvrir nos produits
            </a>
        </div>
        @endif
    </div>
</section>

{{-- Footer --}}
@include('sections.vitrine.footer')

{{-- Scripts Panier --}}
<script>
// Token CSRF pour les requêtes AJAX
const csrfToken = '{{ csrf_token() }}';

// Mettre à jour la quantité
function updateQuantite(id, delta) {
    const input = document.querySelector(`.quantite-input[data-id="${id}"]`);
    let newVal = parseInt(input.value) + delta;
    if (newVal < 1) newVal = 1;
    input.value = newVal;
    setQuantite(id, newVal);
}

// Définir une quantité
function setQuantite(id, quantite) {
    if (quantite < 1) quantite = 1;
    
    fetch(`/panier/modifier/${id}`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ quantite: parseInt(quantite) })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Mettre à jour le sous-total de l'item
            const item = document.querySelector(`.panier-item[data-id="${id}"]`);
            const prix = parseInt(item.querySelector('.text-accent').textContent.replace(/[^0-9]/g, ''));
            item.querySelector('.sous-total').textContent = formatPrix(prix * quantite) + ' F';
            
            // Mettre à jour les totaux
            document.getElementById('sous-total-recap').textContent = formatPrix(data.total) + ' F';
            document.getElementById('total-recap').textContent = formatPrix(data.total) + ' F';
            
            // Mettre à jour le compteur du panier
            updateCartCount(data.count);
        }
    });
}

// Supprimer un item
function supprimerItem(id) {
    if (!confirm('Voulez-vous retirer ce produit du panier ?')) return;
    
    fetch(`/panier/supprimer/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Supprimer l'élément du DOM
            const item = document.querySelector(`.panier-item[data-id="${id}"]`);
            item.remove();
            
            // Mettre à jour les totaux
            document.getElementById('sous-total-recap').textContent = formatPrix(data.total) + ' F';
            document.getElementById('total-recap').textContent = formatPrix(data.total) + ' F';
            
            // Mettre à jour le compteur
            updateCartCount(data.count);
            
            // Si panier vide, recharger la page
            if (data.count === 0) {
                location.reload();
            }
        }
    });
}

// Vider le panier
function viderPanier() {
    if (!confirm('Voulez-vous vraiment vider tout le panier ?')) return;
    
    fetch('/panier/vider', {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateCartCount(0);
            location.reload();
        }
    });
}

// Formater le prix
function formatPrix(prix) {
    return prix.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Mettre à jour le compteur du panier dans la navigation
function updateCartCount(count) {
    const cartCountElements = document.querySelectorAll('.cart-count');
    cartCountElements.forEach(el => {
        el.textContent = count;
        if (count > 0) {
            el.classList.remove('hidden');
        } else {
            el.classList.add('hidden');
        }
    });
}
</script>

@endsection

@php
// Fonction helper pour générer le message WhatsApp
function genererMessageWhatsApp($panier, $total) {
    $message = "🛒 *Nouvelle Commande - Tolou Diapy*\n\n";
    $message .= "Bonjour, je souhaite commander :\n\n";
    
    foreach($panier as $item) {
        $message .= "• {$item['nom']} x{$item['quantite']} - " . number_format($item['prix'] * $item['quantite'], 0, ',', '.') . " F\n";
    }
    
    $message .= "\n💰 *Total : " . number_format($total, 0, ',', '.') . " F*\n\n";
    $message .= "Merci de me confirmer la disponibilité et le délai de livraison.";
    
    return $message;
}
@endphp
