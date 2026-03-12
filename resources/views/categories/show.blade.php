@extends('layouts.app')

@section('title', 'Catégorie : ' . $category->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Fil d'Ariane -->
    <nav class="flex mb-8 text-sm">
        <a href="{{ route('home') }}" class="text-gray-500 hover:text-blue-600">Accueil</a>
        <span class="mx-2 text-gray-400">/</span>
        <a href="{{ route('categories.index') }}" class="text-gray-500 hover:text-blue-600">Catégories</a>
        <span class="mx-2 text-gray-400">/</span>
        <span class="text-gray-900 font-medium">{{ $category->name }}</span>
    </nav>

    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Catégorie : {{ $category->name }}</h1>
        <p class="text-gray-600 mt-2">{{ $books->total() }} livre(s) disponible(s) dans cette catégorie</p>
    </div>

    <!-- Grille des livres -->
    @if($books->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($books as $book)
                <a href="{{ route('catalogue.show', $book) }}" class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                    @if($book->cover_image)
                        <img src="{{ Storage::url($book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                            <i class="fas fa-book text-4xl text-gray-400"></i>
                        </div>
                    @endif
                    
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 mb-1">{{ Str::limit($book->title, 30) }}</h3>
                        <p class="text-sm text-gray-600 mb-2">{{ $book->author }}</p>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">
                                @if($book->isDigital())
                                    <i class="fas fa-cloud mr-1 text-purple-500"></i> Numérique
                                @else
                                    <i class="fas fa-book mr-1 text-green-500"></i> 
                                    {{ $book->available_copies }}/{{ $book->total_copies }}
                                @endif
                            </span>
                            <span class="text-blue-600 group-hover:translate-x-2 transition">
                                <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $books->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            <h3 class="mt-4 text-lg font-medium text-gray-900">Aucun livre dans cette catégorie</h3>
            <p class="text-gray-500">Découvrez d'autres catégories ou revenez plus tard.</p>
            <a href="{{ route('categories.index') }}" class="mt-4 inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Voir toutes les catégories
            </a>
        </div>
    @endif
</div>
@endsection
