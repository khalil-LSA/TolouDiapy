@include('sections.admin.head')

<body>
    @include('sections.admin.loader')

    <div id="page-container" class="fade page-sidebar-fixed page-header-fixed">
        @include('sections.admin.menuHaut')
        @include('sections.admin.menuGauche')

        <div id="content" class="content">
            <ol class="breadcrumb float-xl-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Accueil</a></li>
                <li class="breadcrumb-item active">Produits</li>
            </ol>

            <h1 class="page-header mb-3">Gestion des Produits</h1>

            {{-- Messages de succès/erreur --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    {{ session('error') }}
                </div>
            @endif

            {{-- Bouton Ajouter --}}
            <div class="mb-3">
                <a href="{{ route('produits.create') }}" class="btn btn-success">
                    <i class="fa fa-plus mr-2"></i>Ajouter un produit
                </a>
            </div>

            {{-- Tableau des produits --}}
            <div class="card border-0 mb-3 bg-dark text-white">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-dark table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Nom</th>
                                    <th>Catégorie</th>
                                    <th>Prix (FCFA)</th>
                                    <th>Stock</th>
                                    <th>Statut</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($produits as $produit)
                                    <tr>
                                        <td>
                                            @if($produit->image)
                                                <img src="{{ asset('storage/' . $produit->image) }}" alt="{{ $produit->nom_produit }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                            @else
                                                <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                    <i class="fa fa-image text-white-50"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="align-middle">{{ $produit->nom_produit }}</td>
                                        <td class="align-middle">{{ $produit->categorie->nom_categorie ?? 'N/A' }}</td>
                                        <td class="align-middle font-weight-bold">{{ number_format($produit->prix_unitaire, 0, ',', ' ') }}</td>
                                        <td class="align-middle">
                                            <span class="badge {{ $produit->stock_disponible > 5 ? 'badge-success' : ($produit->stock_disponible > 0 ? 'badge-warning' : 'badge-danger') }}">
                                                {{ $produit->stock_disponible }}
                                            </span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge {{ $produit->statut == 'disponible' ? 'badge-success' : 'badge-danger' }}">
                                                {{ ucfirst($produit->statut ?? 'disponible') }}
                                            </span>
                                        </td>
                                        <td class="align-middle text-center">
                                            <a href="{{ route('produits.edit', $produit) }}" class="btn btn-sm btn-warning" title="Modifier">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form action="{{ route('produits.destroy', $produit) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <i class="fa fa-box-open fa-3x mb-3 text-white-50"></i>
                                            <p class="mb-0">Aucun produit trouvé</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if($produits->hasPages())
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $produits->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        @include('sections.admin.config')

        <a href="javascript:;" class="btn btn-icon btn-circle btn-success btn-scroll-to-top fade" data-click="scroll-top">
            <i class="fa fa-angle-up"></i>
        </a>
    </div>

    @include('sections.admin.script')
</body>
</html>
