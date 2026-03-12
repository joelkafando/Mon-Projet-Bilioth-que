@extends('layouts.app')

@section('title', 'Modifier la catégorie')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Modifier la catégorie</h1>
        <p class="mt-2 text-sm text-gray-600">Modifiez le nom de la catégorie "{{ $category->name }}".</p>
    </div>

    <!-- Formulaire de modification -->
    <div class="bg-white rounded-lg shadow overflow-hidden max-w-2xl">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <!-- Nom de la catégorie -->
            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Nom de la catégorie <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       name="name" 
                       id="name" 
                       value="{{ old('name', $category->name) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('name') border-red-500 @enderror"
                       placeholder="ex: Romans, Sciences, Histoire..."
                       required>
                
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Statistiques (optionnel) -->
            <div class="mb-6 p-4 bg-gray-50 rounded-md">
                <h3 class="text-sm font-medium text-gray-700 mb-2">Informations</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500">Livres dans cette catégorie:</span>
                        <span class="font-medium ml-1">{{ $category->books_count ?? $category->books()->count() }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">Date de création:</span>
                        <span class="font-medium ml-1">{{ $category->created_at ? $category->created_at->format('d/m/Y') : 'N/A' }}</span>
                    </div>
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>

    <!-- Zone de danger (suppression) -->
    @if($category->books()->count() == 0)
    <div class="mt-6 max-w-2xl">
        <div class="bg-white rounded-lg shadow overflow-hidden border border-red-200">
            <div class="p-6">
                <h3 class="text-lg font-medium text-red-900 mb-2">Zone de danger</h3>
                <p class="text-sm text-gray-600 mb-4">
                    Cette catégorie ne contient aucun livre. Vous pouvez la supprimer définitivement.
                </p>
                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition"
                            onclick="return confirm('Êtes-vous absolument sûr de vouloir supprimer cette catégorie ?')">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Supprimer la catégorie
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection