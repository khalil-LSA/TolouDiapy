@include('sections.admin.head')

<body>
    @include('sections.admin.loader')

    <div id="page-container" class="fade page-sidebar-fixed page-header-fixed">
        @include('sections.admin.menuHaut')
        @include('sections.admin.menuGauche')

        <div id="content" class="content">
            <ol class="breadcrumb float-xl-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Accueil</a></li>
                <li class="breadcrumb-item active">Catégories</li>
            </ol>

            <h1 class="page-header mb-3">
                <i class="fa fa-tags text-pink mr-2"></i>Gestion des Catégories
            </h1>

            {{-- Messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <i class="fa fa-check-circle mr-2"></i>{{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <i class="fa fa-exclamation-circle mr-2"></i>{{ session('error') }}
                </div>
            @endif

            {{-- Bouton Ajouter --}}
            <div class="mb-3">
                <a href="{{ route('categories.create') }}" class="btn btn-pink">
                    <i class="fa fa-plus mr-2"></i>Nouvelle Catégorie
                </a>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary ml-2">
                    <i class="fa fa-arrow-left mr-2"></i>Retour au Dashboard
                </a>
            </div>

            {{-- Tableau des catégories --}}
            <div class="card border-0 mb-3 bg-dark text-white">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-dark table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Nom de la Catégorie</th>
                                    <th>Nombre de Produits</th>
                                    <th>État</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $categorie)
                                    <tr>
                                        <td>
                                            @if($categorie->image)
                                                <img src="{{ asset('storage/' . $categorie->image) }}" alt="{{ $categorie->nom_categorie }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                            @else
                                                <div class="bg-gradient-pink rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                    <i class="fa fa-tag text-white"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="align-middle font-weight-bold">{{ $categorie->nom_categorie }}</td>
                                        <td class="align-middle">
                                            <span class="badge badge-info badge-lg">{{ $categorie->produits_count ?? 0 }} produit(s)</span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge {{ $categorie->etat == 'actif' ? 'badge-success' : 'badge-danger' }}">
                                                {{ ucfirst($categorie->etat ?? 'actif') }}
                                            </span>
                                        </td>
                                        <td class="align-middle text-center">
                                            <a href="{{ route('categories.edit', $categorie) }}" class="btn btn-sm btn-warning" title="Modifier">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            @if(($categorie->produits_count ?? 0) == 0)
                                                <form action="{{ route('categories.destroy', $categorie) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <button class="btn btn-sm btn-secondary" disabled title="Contient des produits">
                                                    <i class="fa fa-lock"></i>
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <i class="fa fa-folder-open fa-3x mb-3 text-white-50"></i>
                                            <p class="mb-0">Aucune catégorie trouvée</p>
                                            <a href="{{ route('categories.create') }}" class="btn btn-pink btn-sm mt-3">Créer une catégorie</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if($categories->hasPages())
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $categories->links() }}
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
