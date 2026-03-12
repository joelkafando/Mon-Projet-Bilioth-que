@extends('layouts.app')

@section('title', 'Toutes les catégories')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Toutes les catégories</h1>
        <p class="text-gray-600 mt-2">Parcourez nos livres par catégorie</p>
    </div>

    <!-- Grille des catégories -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($categories as $category)
            <a href="{{ route('categories.show', $category) }}" 
               class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition group">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold text-gray-900 group-hover:text-blue-600 transition">
                            {{ $category->name }}
                        </h2>
                        <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-sm font-medium">
                            {{ $category->books_count ?? $category->books()->count() }} livre(s)
                        </span>
                    </div>
                    
                    <!-- Statistiques rapides -->
                    <div class="grid grid-cols-2 gap-3 text-sm text-gray-600">
                        <div>
                            <span class="text-gray-400">Disponibles</span>
                            <p class="font-medium">{{ $category->getAvailableBooksCountAttribute() }}</p>
                        </div>
                        <div>
                            <span class="text-gray-400">Numériques</span>
                            <p class="font-medium">{{ $category->getDigitalBooksCountAttribute() }}</p>
                        </div>
                    </div>
                    
                    <!-- Flèche indication -->
                    <div class="mt-4 flex justify-end text-blue-600">
                        <i class="fas fa-arrow-right group-hover:translate-x-2 transition"></i>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-3 text-center py-12">
                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">Aucune catégorie</h3>
                <p class="text-gray-500">Les catégories seront bientôt disponibles.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
