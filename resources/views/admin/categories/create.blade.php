@extends('layouts.app')

@section('title', 'Créer une catégorie')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Créer une nouvelle catégorie</h1>
        <p class="mt-2 text-sm text-gray-600">Ajoutez une catégorie pour organiser vos livres.</p>
    </div>

    <!-- Formulaire de création -->
    <div class="bg-white rounded-lg shadow overflow-hidden max-w-2xl">
        <form action="{{ route('admin.categories.store') }}" method="POST" class="p-6">
            @csrf

            <!-- Nom de la catégorie -->
            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Nom de la catégorie <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       name="name" 
                       id="name" 
                       value="{{ old('name') }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('name') border-red-500 @enderror"
                       placeholder="ex: Romans, Sciences, Histoire..."
                       required>
                
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
                
                <p class="mt-2 text-sm text-gray-500">
                    Le nom doit être unique et contenir maximum 100 caractères.
                </p>
            </div>

            <!-- Aperçu (optionnel) -->
            <div class="mb-6 p-4 bg-gray-50 rounded-md">
                <h3 class="text-sm font-medium text-gray-700 mb-2">Aperçu</h3>
                <div class="flex items-center space-x-2">
                    <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm">
                        <span id="preview">Romans</span>
                    </span>
                </div>
            </div>

            <!-- Boutons d'action -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t">
                <a href="{{ route('admin.categories.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition">
                    Annuler
                </a>
                <button type="submit" 
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Créer la catégorie
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Script simple pour l'aperçu en temps réel
    document.getElementById('name').addEventListener('input', function(e) {
        const preview = document.getElementById('preview');
        const value = e.target.value.trim();
        preview.textContent = value || 'Romans';
    });
</script>
@endpush