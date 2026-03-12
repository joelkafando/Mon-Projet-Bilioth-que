{{-- resources/views/catalogue/show.blade.php --}}
@extends('layouts.app')

@section('title', $book->title . ' - Détail du livre')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Fil d'Ariane -->
    <nav class="flex mb-8 text-sm">
        <a href="{{ route('home') }}" class="text-gray-500 hover:text-blue-600">Accueil</a>
        <span class="mx-2 text-gray-400">/</span>
        <a href="{{ route('catalogue.index') }}" class="text-gray-500 hover:text-blue-600">Catalogue</a>
        <span class="mx-2 text-gray-400">/</span>
        <span class="text-gray-900 font-medium">{{ $book->title }}</span>
    </nav>

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="md:flex">
            <!-- Image du livre -->
            <div class="md:w-1/3 p-6 bg-gray-50">
                @if($book->cover_image)
                    <img src="{{ Storage::url($book->cover_image) }}" 
                         alt="{{ $book->title }}" 
                         class="w-full rounded-lg shadow-lg">
                @else
                    <div class="w-full aspect-w-3 aspect-h-4 bg-gradient-to-br from-blue-50 to-indigo-100 rounded-lg shadow-lg flex items-center justify-center">
                        <i class="fas fa-book text-8xl text-blue-300"></i>
                    </div>
                @endif

                <!-- Badges sous l'image -->
                <div class="mt-4 space-y-2">
                    @if($book->isDigital())
                        <span class="block bg-purple-100 text-purple-800 text-sm px-3 py-2 rounded-lg">
                            <i class="fas fa-cloud mr-2"></i>Livre numérique
                        </span>
                    @else
                        <span class="block bg-green-100 text-green-800 text-sm px-3 py-2 rounded-lg">
                            <i class="fas fa-book mr-2"></i>Livre physique
                        </span>
                    @endif

                    @if($book->category)
                        <span class="block bg-gray-100 text-gray-800 text-sm px-3 py-2 rounded-lg">
                            <i class="fas fa-tag mr-2"></i>{{ $book->category->name }}
                        </span>
                    @endif

                    @if($book->provider)
                        <span class="block bg-blue-100 text-blue-800 text-sm px-3 py-2 rounded-lg">
                            <i class="fas fa-cloud-upload-alt mr-2"></i>Fournisseur : {{ $book->provider->name }}
                        </span>
                    @endif
                </div>
            </div>

            <!-- Informations détaillées -->
            <div class="md:w-2/3 p-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $book->title }}</h1>
                <p class="text-xl text-gray-600 mb-4">par <span class="font-medium">{{ $book->author }}</span></p>

                <!-- Métadonnées -->
                <div class="grid grid-cols-2 gap-4 mb-6">
                    @if($book->isbn)
                        <div>
                            <span class="text-sm text-gray-500">ISBN</span>
                            <p class="font-medium">{{ $book->isbn }}</p>
                        </div>
                    @endif

                    @if($book->published_year)
                        <div>
                            <span class="text-sm text-gray-500">Année de publication</span>
                            <p class="font-medium">{{ $book->published_year }}</p>
                        </div>
                    @endif

                    @if($book->publisher)
                        <div>
                            <span class="text-sm text-gray-500">Éditeur</span>
                            <p class="font-medium">{{ $book->publisher }}</p>
                        </div>
                    @endif
                </div>

                <!-- Description -->
                @if($book->description)
                    <div class="mb-6">
                        <h2 class="text-lg font-semibold mb-2">Description</h2>
                        <p class="text-gray-700 leading-relaxed">{{ $book->description }}</p>
                    </div>
                @endif

                <!-- Disponibilité -->
                <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                    <h2 class="text-lg font-semibold mb-3">Disponibilité</h2>
                    
                    @if($book->isDigital())
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Emprunts simultanés maximum :</span>
                                <span class="font-medium">{{ $book->max_simultaneous_loans }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Emprunts en cours :</span>
                                <span class="font-medium">{{ $book->activeDigitalLoansCount() }}</span>
                            </div>
                            @if($book->licence_expiration_date)
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Licence valable jusqu'au :</span>
                                    <span class="font-medium">{{ $book->licence_expiration_date->format('d/m/Y') }}</span>
                                </div>
                            @endif
                            <div class="mt-3">
                                @if($book->canBorrowDigital())
                                    <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                                        <i class="fas fa-check-circle mr-1"></i>Disponible à l'emprunt numérique
                                    </span>
                                @else
                                    <span class="inline-block bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">
                                        <i class="fas fa-times-circle mr-1"></i>Indisponible pour le moment
                                    </span>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Total d'exemplaires :</span>
                                <span class="font-medium">{{ $book->total_copies }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Exemplaires disponibles :</span>
                                <span class="font-medium">{{ $book->available_copies }}</span>
                            </div>
                            <div class="mt-3">
                                @if($book->available_copies > 0)
                                    <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                                        <i class="fas fa-check-circle mr-1"></i>{{ $book->available_copies }} exemplaire(s) disponible(s)
                                    </span>
                                @else
                                    <span class="inline-block bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">
                                        <i class="fas fa-times-circle mr-1"></i>Indisponible pour le moment
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Actions pour membres connectés -->
                @auth('member')
                    <div class="flex flex-wrap gap-3">
                        @if($book->isDigital() && $book->canBorrowDigital())
                            <form action="{{ route('catalogue.borrow-digital', $book) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition flex items-center">
                                    <i class="fas fa-cloud-download-alt mr-2"></i>
                                    Emprunter la version numérique
                                </button>
                            </form>
                        @elseif(!$book->isDigital() && $book->available_copies > 0)
                            <form action="{{ route('catalogue.borrow', $book) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition flex items-center">
                                    <i class="fas fa-hand-holding-heart mr-2"></i>
                                    Emprunter
                                </button>
                            </form>
                        @else
                            <form action="{{ route('catalogue.reserve', $book) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        class="bg-yellow-600 text-white px-6 py-3 rounded-lg hover:bg-yellow-700 transition flex items-center">
                                    <i class="fas fa-calendar-plus mr-2"></i>
                                    Réserver
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('catalogue.favorite', $book) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="border border-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-50 transition flex items-center">
                                <i class="far fa-heart mr-2"></i>
                                Ajouter aux favoris
                            </button>
                        </form>
                    </div>
                @else
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <p class="text-yellow-800">
                            <i class="fas fa-info-circle mr-2"></i>
                            <a href="{{ route('login') }}" class="font-medium underline">Connectez-vous</a> 
                            ou 
                            <a href="{{ route('register') }}" class="font-medium underline">inscrivez-vous</a> 
                            pour emprunter ou réserver ce livre.
                        </p>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    <!-- Livres similaires -->
    @if(isset($similarBooks) && $similarBooks->count() > 0)
        <div class="mt-12">
            <h2 class="text-2xl font-bold mb-6">Vous pourriez aussi aimer</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($similarBooks as $similar)
                    <a href="{{ route('catalogue.show', $similar) }}" class="bg-white rounded-lg shadow hover:shadow-lg transition p-3">
                        @if($similar->cover_image)
                            <img src="{{ Storage::url($similar->cover_image) }}" alt="{{ $similar->title }}" class="w-full h-32 object-cover rounded mb-2">
                        @else
                            <div class="w-full h-32 bg-gray-100 rounded mb-2 flex items-center justify-center">
                                <i class="fas fa-book text-2xl text-gray-400"></i>
                            </div>
                        @endif
                        <h3 class="font-medium text-sm">{{ Str::limit($similar->title, 30) }}</h3>
                        <p class="text-xs text-gray-600">{{ $similar->author }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection