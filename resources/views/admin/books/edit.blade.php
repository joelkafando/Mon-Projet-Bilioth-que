@extends('layouts.app')

@section('title', 'Modifier un livre')

@section('content')
<div class="max-w-3xl mx-auto px-4">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold mb-8">Modifier le livre</h1>

        <form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Titre *</label>
                    <input type="text" name="title" value="{{ old('title', $book->title) }}" required
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Auteur *</label>
                    <input type="text" name="author" value="{{ old('author', $book->author) }}" required
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">ISBN *</label>
                    <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}" required
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Année</label>
                    <input type="number" name="published_year" value="{{ old('published_year', $book->published_year) }}"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Éditeur</label>
                    <input type="text" name="publisher" value="{{ old('publisher', $book->publisher) }}"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Catégorie</label>
                    <select name="category_id" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Sélectionner</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $book->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Type *</label>
                    <select name="type" id="type" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="physical" {{ $book->type == 'physical' ? 'selected' : '' }}>Physique</option>
                        <option value="digital" {{ $book->type == 'digital' ? 'selected' : '' }}>Numérique</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Exemplaires *</label>
                    <input type="number" name="total_copies" id="total_copies" value="{{ old('total_copies', $book->total_copies) }}" min="1" required
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Type de source (uniquement pour les livres numériques) -->
            <div class="mb-4 p-4 bg-gray-50 rounded-lg" id="source_type_container">
                <label class="block text-gray-700 mb-2">Source du livre numérique</label>
                <div class="flex space-x-4">
                    <label class="inline-flex items-center">
                        <input type="radio" name="source_type" value="upload" 
                               {{ !$book->is_external ? 'checked' : '' }} class="form-radio source-type-radio">
                        <span class="ml-2">Uploader un fichier</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="source_type" value="url" 
                               {{ $book->is_external ? 'checked' : '' }} class="form-radio source-type-radio">
                        <span class="ml-2">Lien externe (URL)</span>
                    </label>
                </div>
                <p class="text-sm text-gray-500 mt-1">
                    <i class="fas fa-info-circle mr-1"></i>
                    Les liens externes permettent d'économiser votre espace disque
                </p>
            </div>

            <!-- Champ URL externe -->
            <div class="mb-4" id="external_url_field">
                <label class="block text-gray-700 mb-2">URL du livre @if($book->type == 'digital' && $book->is_external)*@endif</label>
                <input type="url" name="external_url" id="external_url" 
                       value="{{ old('external_url', $book->external_url) }}"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                       placeholder="https://example.com/livre.pdf">
                <p class="text-sm text-gray-500 mt-1">
                    <i class="fas fa-external-link-alt mr-1"></i>
                    Le livre doit être accessible publiquement (PDF, EPUB, etc.)
                </p>
                
                @if($book->is_external && $book->external_url)
                <div class="mt-2 p-2 bg-blue-50 rounded">
                    <p class="text-sm">
                        <strong>URL actuelle :</strong> 
                        <a href="{{ $book->external_url }}" target="_blank" class="text-blue-600 hover:underline">
                            {{ $book->external_url }}
                        </a>
                    </p>
                </div>
                @endif
            </div>
            
            <!-- Message pour les fichiers uploadés existants -->
            @if($book->type == 'digital' && !$book->is_external && $book->encrypted_file_path)
            <div class="mb-4 p-4 bg-green-50 rounded-lg">
                <p class="text-sm text-green-700">
                    <i class="fas fa-file-pdf mr-2"></i>
                    <strong>Fichier actuel :</strong> Un fichier est déjà associé à ce livre.
                    <br>
                    <small>Si vous uploadez un nouveau fichier, l'ancien sera remplacé.</small>
                </p>
            </div>
            @endif
            
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="4" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('description', $book->description) }}</textarea>
            </div>
            
            @if($book->cover_image)
            <div class="mb-4">
                <p class="text-gray-700 mb-2">Image actuelle</p>
                <img src="{{ Storage::url($book->cover_image) }}" alt="{{ $book->title }}" class="h-32 object-cover">
            </div>
            @endif
            
            <div class="mb-6" id="cover_image_container">
                <label class="block text-gray-700 mb-2">Nouvelle image (optionnel)</label>
                <input type="file" name="cover_image" accept="image/*" class="w-full px-4 py-2 border rounded-lg">
            </div>

            <!-- Champs supplémentaires pour les livres numériques -->
            <div class="mb-4 p-4 bg-gray-50 rounded-lg" id="digital_options">
                <h3 class="font-semibold text-gray-700 mb-3">Options pour livre numérique</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-600 mb-2">Emprunts simultanés max</label>
                        <input type="number" name="max_simultaneous_loans" id="max_simultaneous_loans" 
                               value="{{ old('max_simultaneous_loans', $book->max_simultaneous_loans ?? 3) }}" min="1"
                               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-600 mb-2">Date d'expiration de licence</label>
                        <input type="date" name="licence_expiration_date" id="licence_expiration_date"
                               value="{{ old('licence_expiration_date', $book->licence_expiration_date ? $book->licence_expiration_date->format('Y-m-d') : '') }}"
                               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                @if($book->isDigital())
                <div class="mt-3 p-2 bg-yellow-50 rounded">
                    <p class="text-sm text-yellow-700">
                        <i class="fas fa-info-circle mr-1"></i>
                        <strong>État actuel :</strong> 
                        @if($book->is_external)
                            Source externe (URL)
                        @else
                            Fichier uploadé {{ $book->encrypted_file_path ? '(présent)' : '(absent)' }}
                        @endif
                    </p>
                </div>
                @endif
            </div>
            
            <div class="flex space-x-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Mettre à jour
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
        const coverImageContainer = document.getElementById('cover_image_container');
        const digitalOptions = document.getElementById('digital_options');
        const totalCopies = document.getElementById('total_copies');
        
        if (type === 'digital') {
            // Afficher les options numériques
            sourceContainer.style.display = 'block';
            digitalOptions.style.display = 'block';
            
            // Pour les livres numériques, on peut suggérer total_copies = 1
            if (totalCopies.value > 1) {
                totalCopies.value = 1;
            }
            totalCopies.readOnly = true;
            
            // Gérer l'affichage selon le radio sélectionné
            const selectedSource = document.querySelector('input[name="source_type"]:checked').value;
            if (selectedSource === 'url') {
                urlField.style.display = 'block';
                coverImageContainer.style.display = 'block';
                document.getElementById('external_url').required = true;
            } else {
                urlField.style.display = 'none';
                coverImageContainer.style.display = 'block';
                document.getElementById('external_url').required = false;
            }
        } else {
            // Mode physique
            sourceContainer.style.display = 'none';
            urlField.style.display = 'none';
            digitalOptions.style.display = 'none';
            coverImageContainer.style.display = 'block';
            totalCopies.readOnly = false;
            document.getElementById('external_url').required = false;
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

    // Confirmation avant changement de type
    document.getElementById('type').addEventListener('change', function(e) {
        const newType = this.value;
        const currentType = '{{ $book->type }}';
        
        if (currentType !== newType) {
            const message = "Attention : Changer le type de livre peut affecter les données associées. Continuer ?";
            if (!confirm(message)) {
                this.value = currentType;
                toggleSourceFields();
            }
        }
    });

    // Validation supplémentaire à la soumission
    document.querySelector('form').addEventListener('submit', function(e) {
        const type = document.getElementById('type').value;
        
        if (type === 'digital') {
            const sourceType = document.querySelector('input[name="source_type"]:checked')?.value;
            
            if (sourceType === 'url') {
                const url = document.getElementById('external_url').value;
                if (!url) {
                    e.preventDefault();
                    alert('Veuillez renseigner l\'URL du livre numérique');
                }
            }
        }
    });
</script>
@endpush