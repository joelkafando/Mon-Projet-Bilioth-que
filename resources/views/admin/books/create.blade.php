@extends('layouts.app')

@section('title', 'Ajouter un livre')

@section('content')
<div class="max-w-3xl mx-auto px-4">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold mb-8">Ajouter un livre</h1>

        <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Titre *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Auteur *</label>
                    <input type="text" name="author" value="{{ old('author') }}" required
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">ISBN *</label>
                    <input type="text" name="isbn" value="{{ old('isbn') }}" required
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                
                <!-- Année (devenu obligatoire) -->
<div class="mb-4">
    <label class="block text-gray-700 mb-2">Année <span class="text-red-500">*</span></label>
    <input type="number" name="published_year" value="{{ old('published_year') }}" required
           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
</div>

<!-- Éditeur (devenu obligatoire) -->
<div class="mb-4">
    <label class="block text-gray-700 mb-2">Éditeur <span class="text-red-500">*</span></label>
    <input type="text" name="publisher" value="{{ old('publisher') }}" required
           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
</div>

<!-- Catégorie (devenu obligatoire) -->
<div class="mb-4">
    <label class="block text-gray-700 mb-2">Catégorie <span class="text-red-500">*</span></label>
    <select name="category_id" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
        <option value="">Sélectionner une catégorie</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>
</div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Type *</label>
                    <select name="type" id="type" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="physical">Physique</option>
                        <option value="digital">Numérique</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Exemplaires *</label>
                    <input type="number" name="total_copies" id="total_copies" value="1" min="1" required
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Type de source (uniquement pour les livres numériques) -->
            <div class="mb-4" id="source_type_container" style="display: none;">
                <label class="block text-gray-700 mb-2">Source du livre numérique</label>
                <div class="flex space-x-4">
                    <label class="inline-flex items-center">
                        <input type="radio" name="source_type" value="upload" checked class="form-radio source-type-radio">
                        <span class="ml-2">Uploader un fichier</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="source_type" value="url" class="form-radio source-type-radio">
                        <span class="ml-2">Lien externe (URL)</span>
                    </label>
                </div>
                <p class="text-sm text-gray-500 mt-1">
                    <i class="fas fa-info-circle mr-1"></i>
                    Les liens externes permettent d'économiser votre espace disque
                </p>
            </div>

            <!-- Champ URL externe (caché par défaut) -->
            <div class="mb-4" id="external_url_field" style="display: none;">
                <label class="block text-gray-700 mb-2">URL du livre *</label>
                <input type="url" name="external_url" id="external_url" value="{{ old('external_url') }}"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                       placeholder="https://example.com/livre.pdf">
                <p class="text-sm text-gray-500 mt-1">
                    <i class="fas fa-external-link-alt mr-1"></i>
                    Le livre doit être accessible publiquement (PDF, EPUB, etc.)
                </p>
                <p class="text-sm text-gray-500">
                    <i class="fas fa-check-circle mr-1"></i>
                    Exemples : Gallica, Project Gutenberg, Internet Archive
                </p>
            </div>

            <!-- Champ fichier pour upload (caché par défaut) -->
            <div class="mb-4" id="upload_field" style="display: none;">
               <label class="block text-gray-700 mb-2">Fichier du livre *</label>
                <input type="file" name="file" id="file" accept=".pdf,.epub" 
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
               <p class="text-sm text-gray-500 mt-1">
                   <i class="fas fa-info-circle mr-1"></i>
                  Formats acceptés : PDF, EPUB (max 50MB)
                 </p>
                <p class="text-sm text-gray-500">
                    <i class="fas fa-hdd mr-1"></i>
                     Les fichiers seront stockés sur votre serveur
                 </p>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="4" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
            </div>
            
            <div class="mb-6" id="cover_image_container">
                <label class="block text-gray-700 mb-2">Image de couverture</label>
                <input type="file" name="cover_image" accept="image/*" class="w-full px-4 py-2 border rounded-lg">
            </div>

            <!-- Champs supplémentaires pour les livres numériques -->
            <div class="mb-4 p-4 bg-gray-50 rounded-lg" id="digital_options" style="display: none;">
                <h3 class="font-semibold text-gray-700 mb-3">Options pour livre numérique</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-600 mb-2">Emprunts simultanés max</label>
                        <input type="number" name="max_simultaneous_loans" id="max_simultaneous_loans" value="3" min="1"
                               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-600 mb-2">Date d'expiration de licence</label>
                        <input type="date" name="licence_expiration_date" id="licence_expiration_date"
                               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>
            
            <div class="flex space-x-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Créer le livre
                </button>
                <a href="{{ route('admin.books.index') }}" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleSourceFields() {
    const type = document.getElementById('type').value;
    const sourceContainer = document.getElementById('source_type_container');
    const urlField = document.getElementById('external_url_field');
    const uploadField = document.getElementById('upload_field');
    const coverImageContainer = document.getElementById('cover_image_container');
    const digitalOptions = document.getElementById('digital_options');
    const totalCopies = document.getElementById('total_copies');
    
    if (type === 'digital') {
        // Afficher les options numériques
        sourceContainer.style.display = 'block';
        digitalOptions.style.display = 'block';
        
        // Pour les livres numériques, on force total_copies = 1
        totalCopies.value = 1;
        totalCopies.readOnly = true;
        
        // Gérer l'affichage selon le radio sélectionné
        const selectedSource = document.querySelector('input[name="source_type"]:checked').value;
        if (selectedSource === 'url') {
            urlField.style.display = 'block';
            uploadField.style.display = 'none';  // ← AJOUTÉ : cacher upload
            coverImageContainer.style.display = 'block';
            document.getElementById('external_url').required = true;
            if (document.getElementById('file')) {
                document.getElementById('file').required = false;
            }
        } else {
            urlField.style.display = 'none';
            uploadField.style.display = 'block';  // ← AJOUTÉ : afficher upload
            coverImageContainer.style.display = 'block';
            document.getElementById('external_url').required = false;
            if (document.getElementById('file')) {
                document.getElementById('file').required = true;
            }
        }
    } else {
        // Mode physique
        sourceContainer.style.display = 'none';
        urlField.style.display = 'none';
        uploadField.style.display = 'none';  // ← AJOUTÉ : cacher upload
        digitalOptions.style.display = 'none';
        coverImageContainer.style.display = 'block';
        totalCopies.readOnly = false;
        document.getElementById('external_url').required = false;
        if (document.getElementById('file')) {
            document.getElementById('file').required = false;
        }
    }
}

    // Écouter les changements sur le type
    document.getElementById('type').addEventListener('change', toggleSourceFields);
    
    // Écouter les changements sur les radios de source
    document.querySelectorAll('.source-type-radio').forEach(radio => {
        radio.addEventListener('change', toggleSourceFields);
    });
    
    // Initialisation au chargement
    toggleSourceFields();

    // Validation supplémentaire à la soumission
    document.querySelector('form').addEventListener('submit', function(e) {
        const type = document.getElementById('type').value;
        
        if (type === 'digital') {
            const sourceType = document.querySelector('input[name="source_type"]:checked').value;
            
            if (sourceType === 'url') {
                const url = document.getElementById('external_url').value;
                if (!url) {
                    e.preventDefault();
                    alert('Veuillez renseigner l\'URL du livre numérique');
                }
            }
        }
        if (sourceType === 'upload') {
        const file = document.getElementById('file').value;
       if (!file) {
        e.preventDefault();
        alert('Veuillez sélectionner un fichier pour le livre numérique');
    }
}
    });
</script>
@endpush