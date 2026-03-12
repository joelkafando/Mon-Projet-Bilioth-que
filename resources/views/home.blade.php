@extends('layouts.app')

@section('title', 'Accueil - Bibliothèque Universitaire')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl text-white p-12 mb-12">
        <h1 class="text-4xl font-bold mb-4">Bienvenue à la Bibliothèque</h1>
        <p class="text-xl mb-6">Découvrez notre collection de livres physiques et numériques</p>
        
        <div class="flex space-x-4">
            <a href="{{ route('catalogue.index') }}" 
               class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                <i class="fas fa-search mr-2"></i>Explorer le catalogue
            </a>
            @guest('member')
                <a href="{{ route('register') }}" 
                   class="bg-transparent border-2 border-white text-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition">
                    <i class="fas fa-user-plus mr-2"></i>S'inscrire
                </a>
            @endguest
        </div>
    </div>

    <!-- Statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div class="bg-white rounded-lg shadow-lg p-6 text-center">
            <div class="text-4xl text-blue-600 mb-2">{{ $totalBooks }}</div>
            <h3 class="text-gray-600">Livres disponibles</h3>
        </div>
        <div class="bg-white rounded-lg shadow-lg p-6 text-center">
            <div class="text-4xl text-green-600 mb-2">{{ $totalMembers }}</div>
            <h3 class="text-gray-600">Membres actifs</h3>
        </div>
        <div class="bg-white rounded-lg shadow-lg p-6 text-center">
            <div class="text-4xl text-purple-600 mb-2">{{ $availableBooks }}</div>
            <h3 class="text-gray-600">Exemplaires disponibles</h3>
        </div>
    </div>

    <!-- Nouveautés -->
    <h2 class="text-2xl font-bold mb-6">Nouveautés</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-12">
        @forelse($newBooks as $book)
            <a href="{{ route('catalogue.show', $book) }}" class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                @if($book->cover_image)
                    <img src="{{ Storage::url($book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                        <i class="fas fa-book text-4xl text-gray-400"></i>
                    </div>
                @endif
                <div class="p-4">
                    <h3 class="font-semibold text-sm mb-1">{{ Str::limit($book->title, 30) }}</h3>
                    <p class="text-xs text-gray-600">{{ $book->author }}</p>
                </div>
            </a>
        @empty
            <p class="col-span-6 text-center text-gray-500">Aucun livre pour le moment</p>
        @endforelse
    </div>

    <!-- Livres populaires -->
    <h2 class="text-2xl font-bold mb-6">Les plus empruntés</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @forelse($popularBooks as $book)
            <a href="{{ route('catalogue.show', $book) }}" class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                @if($book->cover_image)
                    <img src="{{ Storage::url($book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                        <i class="fas fa-book text-4xl text-gray-400"></i>
                    </div>
                @endif
                <div class="p-4">
                    <h3 class="font-semibold text-sm mb-1">{{ Str::limit($book->title, 30) }}</h3>
                    <p class="text-xs text-gray-600">{{ $book->author }}</p>
                    <p class="text-xs text-blue-600 mt-1">{{ $book->loans_count }} emprunts</p>
                </div>
            </a>
        @empty
            <p class="col-span-6 text-center text-gray-500">Aucun livre pour le moment</p>
        @endforelse
    </div>
</div>
@endsection