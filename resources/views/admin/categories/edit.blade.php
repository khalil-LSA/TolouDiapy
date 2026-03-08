@include('sections.admin.head')

<body>
    @include('sections.admin.loader')

    <div id="page-container" class="fade page-sidebar-fixed page-header-fixed">
        @include('sections.admin.menuHaut')
        @include('sections.admin.menuGauche')

        <div id="content" class="content">
            <ol class="breadcrumb float-xl-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Catégories</a></li>
                <li class="breadcrumb-item active">Modifier</li>
            </ol>

            <h1 class="page-header mb-3">
                <i class="fa fa-edit text-warning mr-2"></i>Modifier la Catégorie
            </h1>

            {{-- Affichage des erreurs --}}
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    {{ session('success') }}
                </div>
            @endif

            <div class="row">
                <div class="col-xl-8">
                    <div class="card border-0 mb-3 bg-dark text-white">
                        <div class="card-body">
                            <form action="{{ route('categories.update', $categorie) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                {{-- Nom de la catégorie --}}
                                <div class="form-group">
                                    <label for="nom_categorie">Nom de la catégorie <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           name="nom_categorie" 
                                           id="nom_categorie" 
                                           class="form-control bg-dark text-white border-secondary @error('nom_categorie') is-invalid @enderror" 
                                           value="{{ old('nom_categorie', $categorie->nom_categorie) }}" 
                                           placeholder="Ex: Légumes Frais, Produits Laitiers..."
                                           required>
                                    @error('nom_categorie')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- État --}}
                                <div class="form-group">
                                    <label for="etat">État</label>
                                    <select name="etat" 
                                            id="etat" 
                                            class="form-control bg-dark text-white border-secondary @error('etat') is-invalid @enderror">
                                        <option value="actif" {{ old('etat', $categorie->etat) == 'actif' ? 'selected' : '' }}>Actif</option>
                                        <option value="inactif" {{ old('etat', $categorie->etat) == 'inactif' ? 'selected' : '' }}>Inactif</option>
                                    </select>
                                    @error('etat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Image de la catégorie --}}
                                <div class="form-group">
                                    <label for="image">Image de la catégorie</label>
                                    
                                    {{-- Image actuelle --}}
                                    @if($categorie->image)
                                        <div class="mb-3">
                                            <p class="text-white-50 small mb-2">Image actuelle :</p>
                                            <img src="{{ asset('storage/' . $categorie->image) }}" alt="{{ $categorie->nom_categorie }}" class="img-thumbnail" style="max-height: 150px;">
                                        </div>
                                    @endif

                                    <div class="custom-file">
                                        <input type="file" 
                                               name="image" 
                                               class="custom-file-input @error('image') is-invalid @enderror" 
                                               id="image" 
                                               accept="image/*"
                                               onchange="previewImage(this)">
                                        <label class="custom-file-label bg-dark text-white border-secondary" for="image">
                                            {{ $categorie->image ? 'Changer l\'image...' : 'Choisir une image...' }}
                                        </label>
                                    </div>
                                    @error('image')
                                        <div class="text-danger mt-1 small">{{ $message }}</div>
                                    @enderror
                                    
                                    {{-- Prévisualisation nouvelle image --}}
                                    <div id="imagePreview" class="mt-3" style="display: none;">
                                        <p class="text-white-50 small mb-2">Nouvelle image :</p>
                                        <img src="" alt="Prévisualisation" class="img-thumbnail" style="max-height: 200px;">
                                    </div>
                                </div>

                                {{-- Boutons --}}
                                <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fa fa-save mr-2"></i>Mettre à jour
                                    </button>
                                    <a href="{{ route('categories.index') }}" class="btn btn-secondary ml-2">
                                        <i class="fa fa-arrow-left mr-2"></i>Retour
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Informations --}}
                <div class="col-xl-4">
                    <div class="card border-0 mb-3 bg-dark text-white">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fa fa-info-circle mr-2"></i>Informations</h5>
                            <hr class="bg-secondary">
                            <p class="small text-white-50">
                                <strong>ID :</strong> #{{ $categorie->id }}
                            </p>
                            <p class="small text-white-50">
                                <strong>Produits :</strong> {{ $categorie->produits()->count() }} produit(s) associé(s)
                            </p>
                            <p class="small text-white-50">
                                <strong>Créée le :</strong> {{ $categorie->created_at->format('d/m/Y à H:i') }}
                            </p>
                            <p class="small text-white-50">
                                <strong>Modifiée le :</strong> {{ $categorie->updated_at->format('d/m/Y à H:i') }}
                            </p>
                        </div>
                    </div>

                    {{-- Zone danger --}}
                    @if($categorie->produits()->count() == 0)
                        <div class="card border-0 mb-3 bg-dark text-white">
                            <div class="card-body">
                                <h5 class="card-title text-danger"><i class="fa fa-exclamation-triangle mr-2"></i>Zone danger</h5>
                                <hr class="bg-secondary">
                                <p class="small text-white-50">
                                    Supprimer cette catégorie de façon permanente.
                                </p>
                                <form action="{{ route('categories.destroy', $categorie) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ? Cette action est irréversible.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fa fa-trash mr-2"></i>Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="card border-0 mb-3 bg-secondary text-white">
                            <div class="card-body">
                                <h5 class="card-title"><i class="fa fa-lock mr-2"></i>Suppression impossible</h5>
                                <hr class="bg-light">
                                <p class="small">
                                    Cette catégorie contient {{ $categorie->produits()->count() }} produit(s). Vous devez d'abord les supprimer ou les déplacer vers une autre catégorie.
                                </p>
                            </div>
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

    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const previewImg = preview.querySelector('img');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
                input.nextElementSibling.textContent = input.files[0].name;
            } else {
                preview.style.display = 'none';
            }
        }
    </script>
</body>
</html>
