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
                <li class="breadcrumb-item active">Nouvelle</li>
            </ol>

            <h1 class="page-header mb-3">
                <i class="fa fa-plus-circle text-pink mr-2"></i>Nouvelle Catégorie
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

            <div class="row">
                <div class="col-xl-8">
                    <div class="card border-0 mb-3 bg-dark text-white">
                        <div class="card-body">
                            <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                {{-- Nom de la catégorie --}}
                                <div class="form-group">
                                    <label for="nom_categorie">Nom de la catégorie <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           name="nom_categorie" 
                                           id="nom_categorie" 
                                           class="form-control bg-dark text-white border-secondary @error('nom_categorie') is-invalid @enderror" 
                                           value="{{ old('nom_categorie') }}" 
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
                                        <option value="actif" {{ old('etat') == 'actif' ? 'selected' : '' }}>Actif</option>
                                        <option value="inactif" {{ old('etat') == 'inactif' ? 'selected' : '' }}>Inactif</option>
                                    </select>
                                    @error('etat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Image de la catégorie --}}
                                <div class="form-group">
                                    <label for="image">Image de la catégorie</label>
                                    <div class="custom-file">
                                        <input type="file" 
                                               name="image" 
                                               class="custom-file-input @error('image') is-invalid @enderror" 
                                               id="image" 
                                               accept="image/*"
                                               onchange="previewImage(this)">
                                        <label class="custom-file-label bg-dark text-white border-secondary" for="image">Choisir une image...</label>
                                    </div>
                                    @error('image')
                                        <div class="text-danger mt-1 small">{{ $message }}</div>
                                    @enderror
                                    
                                    {{-- Prévisualisation --}}
                                    <div id="imagePreview" class="mt-3" style="display: none;">
                                        <img src="" alt="Prévisualisation" class="img-thumbnail" style="max-height: 200px;">
                                    </div>
                                </div>

                                {{-- Boutons --}}
                                <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-pink">
                                        <i class="fa fa-save mr-2"></i>Enregistrer
                                    </button>
                                    <a href="{{ route('categories.index') }}" class="btn btn-secondary ml-2">
                                        <i class="fa fa-arrow-left mr-2"></i>Annuler
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Aide --}}
                <div class="col-xl-4">
                    <div class="card border-0 mb-3 bg-dark text-white">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fa fa-info-circle mr-2"></i>Conseils</h5>
                            <hr class="bg-secondary">
                            <p class="small text-white-50">
                                <strong>Nom :</strong> Choisissez un nom clair et descriptif pour vos clients.
                            </p>
                            <p class="small text-white-50">
                                <strong>État :</strong> Une catégorie inactive ne sera pas visible sur la boutique.
                            </p>
                            <p class="small text-white-50">
                                <strong>Image :</strong> Utilisez une image carrée de qualité (300x300 px recommandé).
                            </p>
                        </div>
                    </div>

                    {{-- Exemples --}}
                    <div class="card border-0 mb-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <div class="card-body text-white">
                            <h5 class="card-title"><i class="fa fa-lightbulb mr-2"></i>Exemples</h5>
                            <ul class="mb-0 small">
                                <li>Légumes Frais</li>
                                <li>Fruits de Saison</li>
                                <li>Élevage - Bœuf</li>
                                <li>Produits Laitiers</li>
                                <li>Épices & Aromates</li>
                            </ul>
                        </div>
                    </div>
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
