@include('sections.admin.head')

<body>
    @include('sections.admin.loader')

    <div id="page-container" class="fade page-sidebar-fixed page-header-fixed">
        @include('sections.admin.menuHaut')
        @include('sections.admin.menuGauche')

        <div id="content" class="content">
            <ol class="breadcrumb float-xl-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('produits.index') }}">Produits</a></li>
                <li class="breadcrumb-item active">Ajouter</li>
            </ol>

            <h1 class="page-header mb-3">Ajouter un Produit</h1>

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
                            <form action="{{ route('produits.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                {{-- Nom du produit --}}
                                <div class="form-group">
                                    <label for="nom_produit">Nom du produit <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           name="nom_produit" 
                                           id="nom_produit" 
                                           class="form-control bg-dark text-white border-secondary @error('nom_produit') is-invalid @enderror" 
                                           value="{{ old('nom_produit') }}" 
                                           placeholder="Ex: Tomates fraîches"
                                           required>
                                    @error('nom_produit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Description --}}
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea name="description" 
                                              id="description" 
                                              rows="4" 
                                              class="form-control bg-dark text-white border-secondary @error('description') is-invalid @enderror" 
                                              placeholder="Description du produit...">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Catégorie --}}
                                <div class="form-group">
                                    <label for="categorie_id">Catégorie <span class="text-danger">*</span></label>
                                    <select name="categorie_id" 
                                            id="categorie_id" 
                                            class="form-control bg-dark text-white border-secondary @error('categorie_id') is-invalid @enderror" 
                                            required>
                                        <option value="">-- Sélectionner une catégorie --</option>
                                        @foreach($categories as $categorie)
                                            <option value="{{ $categorie->id }}" {{ old('categorie_id') == $categorie->id ? 'selected' : '' }}>
                                                {{ $categorie->nom_categorie }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('categorie_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    {{-- Prix unitaire --}}
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="prix_unitaire">Prix unitaire (FCFA) <span class="text-danger">*</span></label>
                                            <input type="number" 
                                                   name="prix_unitaire" 
                                                   id="prix_unitaire" 
                                                   class="form-control bg-dark text-white border-secondary @error('prix_unitaire') is-invalid @enderror" 
                                                   value="{{ old('prix_unitaire') }}" 
                                                   min="0" 
                                                   step="1"
                                                   placeholder="Ex: 1500"
                                                   required>
                                            @error('prix_unitaire')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Stock disponible --}}
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="stock_disponible">Stock disponible <span class="text-danger">*</span></label>
                                            <input type="number" 
                                                   name="stock_disponible" 
                                                   id="stock_disponible" 
                                                   class="form-control bg-dark text-white border-secondary @error('stock_disponible') is-invalid @enderror" 
                                                   value="{{ old('stock_disponible', 0) }}" 
                                                   min="0"
                                                   placeholder="Ex: 100"
                                                   required>
                                            @error('stock_disponible')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                {{-- Statut --}}
                                <div class="form-group">
                                    <label for="statut">Statut</label>
                                    <select name="statut" 
                                            id="statut" 
                                            class="form-control bg-dark text-white border-secondary @error('statut') is-invalid @enderror">
                                        <option value="disponible" {{ old('statut') == 'disponible' ? 'selected' : '' }}>Disponible</option>
                                        <option value="en_rupture" {{ old('statut') == 'en_rupture' ? 'selected' : '' }}>En rupture</option>
                                    </select>
                                    @error('statut')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Image du produit --}}
                                <div class="form-group">
                                    <label for="image">Image du produit</label>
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
                                    <button type="submit" class="btn btn-success">
                                        <i class="fa fa-save mr-2"></i>Enregistrer
                                    </button>
                                    <a href="{{ route('produits.index') }}" class="btn btn-secondary ml-2">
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
                            <h5 class="card-title"><i class="fa fa-info-circle mr-2"></i>Aide</h5>
                            <hr class="bg-secondary">
                            <p class="small text-white-50">
                                <strong>Nom du produit :</strong> Doit être unique dans votre inventaire.
                            </p>
                            <p class="small text-white-50">
                                <strong>Prix unitaire :</strong> En FCFA, sans décimales.
                            </p>
                            <p class="small text-white-50">
                                <strong>Stock :</strong> Quantité disponible en magasin.
                            </p>
                            <p class="small text-white-50">
                                <strong>Image :</strong> Formats acceptés : JPG, PNG, GIF. Taille max : 2 Mo.
                            </p>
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
        // Prévisualisation de l'image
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
                
                // Mettre à jour le label
                input.nextElementSibling.textContent = input.files[0].name;
            } else {
                preview.style.display = 'none';
            }
        }
    </script>
</body>
</html>
