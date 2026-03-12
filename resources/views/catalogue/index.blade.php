{{-- resources/views/catalogue/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Catalogue des livres')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Catalogue des livres</h1>
        <p class="text-gray-600 mt-2">Découvrez notre collection de livres physiques et numériques</p>
    </div>

    <!-- Filtres et recherche -->
    <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
        <form method="GET" action="{{ route('catalogue.index') }}" class="space-y-4">
            <!-- Barre de recherche -->
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">
                    Rechercher un livre
                </label>
                <div class="flex gap-2">
                    <input type="text" 
                           name="search" 
                           id="search"
                           value="{{ request('search') }}"
                           placeholder="Titre, auteur..."
                           class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <button type="submit" 
                            class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-search mr-2"></i>Rechercher
                    </button>
                </div>
            </div>

            <!-- Filtres supplémentaires -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Filtre par catégorie -->
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Catégorie
                    </label>
                    <select name="category_id" 
                            id="category_id"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            onchange="this.form.submit()">
                        <option value="">Toutes les catégories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filtre par type -->
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">
                        Type
                    </label>
                    <select name="type" 
                            id="type"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            onchange="this.form.submit()">
                        <option value="">Tous les types</option>
                        <option value="physical" {{ request('type') == 'physical' ? 'selected' : '' }}>Physique</option>
                        <option value="digital" {{ request('type') == 'digital' ? 'selected' : '' }}>Numérique</option>
                    </select>
                </div>

                <!-- Bouton reset -->
                <div class="flex items-end">
                    <a href="{{ route('catalogue.index') }}" 
                       class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
                        <i class="fas fa-undo mr-2"></i>Réinitialiser
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Grille des livres -->
    @if($books->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($books as $book)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <!-- Image du livre -->
                    <a href="{{ route('catalogue.show', $book) }}" class="block">
                        @if($book->cover_image)
                            <img src="{{ Storage::url($book->cover_image) }}" 
                                 alt="{{ $book->title }}" 
                                 class="w-full h-56 object-cover">
                        @else
                            <div class="w-full h-56 bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center">
                                <i class="fas fa-book text-6xl text-blue-300"></i>
                            </div>
                        @endif
                    </a>

                    <!-- Informations du livre -->
                    <div class="p-4">
                        <a href="{{ route('catalogue.show', $book) }}" class="block">
                            <h3 class="text-lg font-semibold text-gray-900 hover:text-blue-600 transition mb-1">
                                {{ $book->title }}
                            </h3>
                        </a>
                        <p class="text-sm text-gray-600 mb-2">{{ $book->author }}</p>
                        
                        <!-- Badges -->
                        <div class="flex flex-wrap gap-2 mb-3">
                            @if($book->isDigital())
                                <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full">
                                    <i class="fas fa-cloud mr-1"></i>Numérique
                                </span>
                            @else
                                <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                                    <i class="fas fa-book mr-1"></i>Physique
                                </span>
                            @endif

                            @if($book->category)
                                <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full">
                                    {{ $book->category->name }}
                                </span>
                            @endif
                        </div>

                        <!-- Disponibilité -->
                        <div class="mb-3">
                            @if($book->isDigital())
                                @if($book->canBorrowDigital())
                                    <span class="text-green-600 text-sm">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        {{ $book->activeDigitalLoansCount() }}/{{ $book->max_simultaneous_loans }} emprunts
                                    </span>
                                @else
                                    <span class="text-red-600 text-sm">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        Complet
                                    </span>
                                @endif
                            @else
                                @if($book->available_copies > 0)
                                    <span class="text-green-600 text-sm">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        {{ $book->available_copies }} disponible(s)
                                    </span>
                                @else
                                    <span class="text-red-600 text-sm">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        Indisponible
                                    </span>
                                @endif
                            @endif
                        </div>

                        <!-- Actions pour membres connectés -->
                        @auth('member')
                            <div class="flex items-center justify-between border-t pt-3">
                                <div class="flex space-x-2">
                                    @if($book->isAvailable())
                                        <form action="{{ route('catalogue.borrow', $book) }}" method="POST">
                                            @csrf
                                            <button type="submit" 
                                                    class="bg-blue-600 text-white text-sm px-3 py-1 rounded hover:bg-blue-700 transition"
                                                    title="Emprunter">
                                                <i class="fas fa-hand-holding-heart"></i>
                                            </button>
                                        </form>
                                    @elseif($book->isDigital() && $book->canBorrowDigital())
                                        <form action="{{ route('catalogue.borrow-digital', $book) }}" method="POST">
                                            @csrf
                                            <button type="submit" 
                                                    class="bg-purple-600 text-white text-sm px-3 py-1 rounded hover:bg-purple-700 transition"
                                                    title="Emprunter la version numérique">
                                                <i class="fas fa-cloud-download-alt"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('catalogue.reserve', $book) }}" method="POST">
                                            @csrf
                                            <button type="submit" 
                                                    class="bg-yellow-600 text-white text-sm px-3 py-1 rounded hover:bg-yellow-700 transition"
                                                    title="Réserver">
                                                <i class="fas fa-calendar-plus"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('catalogue.favorite', $book) }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                                class="text-gray-500 hover:text-red-500 transition"
                                                title="Ajouter aux favoris">
                                            <i class="far fa-heart text-lg"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $books->links() }}
        </div>
    @else
        <!-- Aucun résultat -->
        <div class="text-center py-12">
            <i class="fas fa-book-open text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-medium text-gray-900 mb-2">Aucun livre trouvé</h3>
            <p class="text-gray-600">Essayez de modifier vos filtres de recherche.</p>
        </div>
    @endif
</div>
@endsection