<div id="content" class="content">
    <ol class="breadcrumb float-xl-right">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Accueil</a></li>
        <li class="breadcrumb-item active">Tableau de bord</li>
    </ol>

    <h1 class="page-header mb-3">Tableau de Bord <small>Tolou Diapy</small></h1>

    {{-- Messages flash --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="fa fa-check-circle mr-2"></i>{{ session('success') }}
        </div>
    @endif

    {{-- STATS CARDS --}}
    <div class="row">
        {{-- Chiffre d'affaires --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 mb-3 overflow-hidden bg-dark text-white">
                <div class="card-body">
                    <div class="mb-2 text-grey"><b>CHIFFRE D'AFFAIRES</b></div>
                    <div class="d-flex align-items-center mb-1">
                        <h2 class="mb-0">{{ number_format($stats['total_ventes'], 0, ',', ' ') }}</h2>
                        <span class="ml-2 text-grey f-s-12">FCFA</span>
                    </div>
                    <div class="text-grey f-s-11">Commandes livrées uniquement</div>
                    <hr class="bg-white-transparent-2">
                    <div class="row">
                        <div class="col-6">
                            <div class="f-s-11 text-grey">Commandes totales</div>
                            <div class="f-s-18 f-w-600">{{ $stats['nb_commandes'] }}</div>
                        </div>
                        <div class="col-6">
                            <div class="f-s-11 text-grey">Clients</div>
                            <div class="f-s-18 f-w-600">{{ $stats['nb_clients'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Produits --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 text-truncate mb-3 bg-dark text-white">
                <div class="card-body">
                    <div class="mb-2 text-grey"><b>PRODUITS</b></div>
                    <div class="d-flex align-items-center mb-1">
                        <h2 class="text-white mb-0">{{ $stats['nb_produits'] }}</h2>
                    </div>
                    <div class="text-grey f-s-11">
                        <span class="text-warning"><b>{{ $stats['stock_faible'] }}</b></span> en stock faible (≤5)
                    </div>
                    <hr class="bg-white-transparent-2">
                    <a href="{{ route('produits.create') }}" class="btn btn-xs btn-success">
                        <i class="fa fa-plus mr-1"></i> Ajouter un produit
                    </a>
                </div>
            </div>
        </div>

        {{-- Catégories --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 text-truncate mb-3 bg-dark text-white">
                <div class="card-body">
                    <div class="mb-2 text-grey"><b>CATÉGORIES</b></div>
                    <div class="d-flex align-items-center mb-1">
                        <h2 class="text-white mb-0">{{ $stats['nb_categories'] }}</h2>
                    </div>
                    <div class="text-grey f-s-11">Catégories de produits actives</div>
                    <hr class="bg-white-transparent-2">
                    <a href="{{ route('categories.create') }}" class="btn btn-xs btn-pink">
                        <i class="fa fa-plus mr-1"></i> Ajouter une catégorie
                    </a>
                </div>
            </div>
        </div>

        {{-- Liens rapides --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 text-truncate mb-3 bg-dark text-white">
                <div class="card-body">
                    <div class="mb-2 text-grey"><b>ACTIONS RAPIDES</b></div>
                    <a href="{{ route('produits.index') }}" class="btn btn-sm btn-inverse btn-block mb-2">
                        <i class="fa fa-leaf mr-2"></i>Gérer les produits
                    </a>
                    <a href="{{ route('categories.index') }}" class="btn btn-sm btn-inverse btn-block mb-2">
                        <i class="fa fa-tags mr-2"></i>Gérer les catégories
                    </a>
                    <a href="{{ route('vitrine') }}" target="_blank" class="btn btn-sm btn-success btn-block">
                        <i class="fa fa-eye mr-2"></i>Voir la vitrine
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Tableau des derniers produits --}}
        <div class="col-xl-8">
            <div class="card border-0 mb-3 bg-dark text-white">
                <div class="card-header bg-dark border-bottom border-secondary d-flex align-items-center justify-content-between">
                    <b>MES DERNIERS PRODUITS</b>
                    <a href="{{ route('produits.create') }}" class="btn btn-xs btn-success">
                        <i class="fa fa-plus mr-1"></i>Nouveau
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Nom</th>
                                    <th>Catégorie</th>
                                    <th>Prix (FCFA)</th>
                                    <th>Stock</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($produits as $produit)
                                    <tr>
                                        <td>
                                            @if($produit->image)
                                                <img src="{{ Str::startsWith($produit->image, 'http') ? $produit->image : asset('storage/'.$produit->image) }}"
                                                     alt="{{ $produit->nom_produit }}"
                                                     style="width:45px;height:45px;object-fit:cover;border-radius:6px;">
                                            @else
                                                <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="width:45px;height:45px;">
                                                    <i class="fa fa-image text-white-50"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="align-middle f-w-600">{{ $produit->nom_produit }}</td>
                                        <td class="align-middle text-grey">{{ $produit->categorie->nom_categorie ?? 'N/A' }}</td>
                                        <td class="align-middle">{{ number_format($produit->prix_unitaire, 0, ',', ' ') }}</td>
                                        <td class="align-middle">
                                            <span class="badge {{ $produit->stock_disponible > 5 ? 'badge-success' : ($produit->stock_disponible > 0 ? 'badge-warning' : 'badge-danger') }}">
                                                {{ $produit->stock_disponible }}
                                            </span>
                                        </td>
                                        <td class="align-middle text-center">
                                            <a href="{{ route('produits.edit', $produit) }}" class="btn btn-sm btn-warning" title="Modifier">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form action="{{ route('produits.destroy', $produit) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Supprimer ce produit ?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-grey">
                                            Aucun produit. <a href="{{ route('produits.create') }}">Créer un produit</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-dark border-top border-secondary text-right">
                    <a href="{{ route('produits.index') }}" class="text-grey f-s-11">
                        Voir tous les produits <i class="fa fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Tableau des catégories --}}
        <div class="col-xl-4">
            <div class="card border-0 mb-3 bg-dark text-white">
                <div class="card-header bg-dark border-bottom border-secondary d-flex align-items-center justify-content-between">
                    <b>CATÉGORIES</b>
                    <a href="{{ route('categories.create') }}" class="btn btn-xs btn-pink">
                        <i class="fa fa-plus mr-1"></i>Nouvelle
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="widget-list widget-list-rounded inverse-mode">
                        @forelse($categories as $categorie)
                            <div class="widget-list-item">
                                <div class="widget-list-media icon">
                                    @if($categorie->image)
                                        <img src="{{ Str::startsWith($categorie->image, 'http') ? $categorie->image : asset('storage/'.$categorie->image) }}"
                                             style="width:30px;height:30px;object-fit:cover;border-radius:50%;" alt="">
                                    @else
                                        <i class="fa fa-tag bg-pink text-white"></i>
                                    @endif
                                </div>
                                <div class="widget-list-content">
                                    <div class="widget-list-title">{{ $categorie->nom_categorie }}</div>
                                    <div class="widget-list-desc text-grey">{{ $categorie->produits_count }} produit(s)</div>
                                </div>
                                <div class="widget-list-action">
                                    <a href="{{ route('categories.edit', $categorie) }}" class="btn btn-xs btn-warning">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="p-3 text-grey text-center">Aucune catégorie</div>
                        @endforelse
                    </div>
                </div>
                <div class="card-footer bg-dark border-top border-secondary text-right">
                    <a href="{{ route('categories.index') }}" class="text-grey f-s-11">
                        Gérer les catégories <i class="fa fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Produits stock faible --}}
    @if($produitsStockFaible->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="card border-0 mb-3 bg-dark text-white">
                <div class="card-header bg-dark border-bottom border-warning d-flex align-items-center">
                    <i class="fa fa-exclamation-triangle text-warning mr-2"></i>
                    <b>STOCK FAIBLE (≤ 5 unités)</b>
                    <span class="badge badge-warning ml-2">{{ $produitsStockFaible->count() }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Catégorie</th>
                                    <th>Stock restant</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($produitsStockFaible as $produit)
                                    <tr>
                                        <td class="f-w-600">{{ $produit->nom_produit }}</td>
                                        <td class="text-grey">{{ $produit->categorie->nom_categorie ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge {{ $produit->stock_disponible == 0 ? 'badge-danger' : 'badge-warning' }}">
                                                {{ $produit->stock_disponible }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('produits.edit', $produit) }}" class="btn btn-xs btn-warning">
                                                <i class="fa fa-edit mr-1"></i>Modifier le stock
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Dernières commandes --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 mb-3 bg-dark text-white">
                <div class="card-header bg-dark border-bottom border-secondary">
                    <b>DERNIÈRES COMMANDES</b>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Client</th>
                                    <th>Montant</th>
                                    <th>Date</th>
                                    <th>État</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dernieresCommandes as $commande)
                                    <tr>
                                        <td class="align-middle text-grey">{{ $commande->id }}</td>
                                        <td class="align-middle f-w-600">{{ $commande->user->nom ?? 'Client inconnu' }}</td>
                                        <td class="align-middle">{{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA</td>
                                        <td class="align-middle text-grey">{{ $commande->created_at->format('d/m/Y') }}</td>
                                        <td class="align-middle">
                                            @php
                                                $badgeClass = match($commande->etat_commande) {
                                                    'Livrée'    => 'badge-success',
                                                    'En cours'  => 'badge-info',
                                                    'Annulée'   => 'badge-danger',
                                                    default     => 'badge-warning',
                                                };
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">{{ $commande->etat_commande }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-grey">Aucune commande pour le moment</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
