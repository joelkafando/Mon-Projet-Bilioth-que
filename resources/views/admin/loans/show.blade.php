@extends('layouts.app')

@section('title', 'Détails de l\'emprunt')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- En-tête -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Détails de l'emprunt #{{ $loan->id }}</h1>
            <p class="text-gray-600 mt-2">Informations complètes sur l'emprunt</p>
        </div>
        <div class="mt-4 md:mt-0 flex space-x-3">
            <a href="{{ route('admin.loans.index') }}" 
               class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Retour à la liste
            </a>
            
          <!--  @if(!$loan->returned_at)
                <form action="{{ route('admin.loans.force-return', $loan) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" 
                            class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center"
                            onclick="return confirm('Confirmer le retour forcé de ce livre ?')">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Retour forcé
                    </button>
                </form>
            @endif -->
        </div>
    </div>

    <!-- Informations de l'emprunt -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Colonne principale : Détails du livre et membre -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Carte du livre -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        Livre emprunté
                    </h2>
                </div>
                <div class="p-6">
                    <div class="flex flex-col md:flex-row">
                        @if($loan->book->cover_image)
                            <div class="md:w-48 flex-shrink-0">
                                <img src="{{ Storage::url($loan->book->cover_image) }}" 
                                     alt="{{ $loan->book->title }}"
                                     class="w-full h-auto rounded-lg shadow">
                            </div>
                        @endif
                        <div class="md:ml-6 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ $loan->book->title }}</h3>
                            <p class="text-lg text-gray-600">par {{ $loan->book->author }}</p>
                            
                            <div class="mt-4 grid grid-cols-2 gap-4">
                                <div>
                                    <span class="text-sm text-gray-500">ISBN</span>
                                    <p class="font-medium">{{ $loan->book->isbn ?? 'Non renseigné' }}</p>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-500">Type</span>
                                    <p>
                                        @if($loan->book->type === 'digital')
                                            <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded text-sm">Numérique</span>
                                        @else
                                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-sm">Physique</span>
                                        @endif
                                    </p>
                                </div>
                                @if($loan->book->category)
                                <div>
                                    <span class="text-sm text-gray-500">Catégorie</span>
                                    <p class="font-medium">{{ $loan->book->category->name }}</p>
                                </div>
                                @endif
                                <div>
                                    <span class="text-sm text-gray-500">Année</span>
                                    <p class="font-medium">{{ $loan->book->published_year ?? 'N/A' }}</p>
                                </div>
                            </div>

                            <div class="mt-4">
                                <a href="{{ route('admin.books.show', $loan->book) }}" 
                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    Voir le livre →
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carte du membre -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-green-600 to-teal-700 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Membre emprunteur
                    </h2>
                </div>
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-16 w-16 bg-indigo-100 rounded-full flex items-center justify-center">
                            <span class="text-indigo-800 font-bold text-xl">
                                {{ strtoupper(substr($loan->member->name, 0, 2)) }}
                            </span>
                        </div>
                        <div class="ml-6">
                            <h3 class="text-xl font-bold text-gray-900">{{ $loan->member->name }}</h3>
                            <p class="text-gray-600">{{ $loan->member->email }}</p>
                            <p class="text-sm text-gray-500 mt-1">{{ $loan->member->phone ?? 'Téléphone non renseigné' }}</p>
                            
                            <div class="mt-3 flex space-x-4">
                                <span class="text-sm">
                                    <span class="text-gray-500">Statut:</span>
                                    @if($loan->member->status === 'active')
                                        <span class="ml-1 text-green-600 font-medium">Actif</span>
                                    @else
                                        <span class="ml-1 text-red-600 font-medium">Suspendu</span>
                                    @endif
                                </span>
                                <span class="text-sm">
                                    <span class="text-gray-500">Rôle:</span>
                                    <span class="ml-1 font-medium">{{ $loan->member->role === 'admin' ? 'Admin' : 'Membre' }}</span>
                                </span>
                            </div>
                        </div>
                    </div>
                    
        
                    </div>
                </div>
            </div>
        </div>

        <!-- Colonne latérale : Informations de l'emprunt -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden sticky top-4">
                <div class="bg-gradient-to-r from-yellow-600 to-amber-700 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Informations
                    </h2>
                </div>
                <div class="p-6 space-y-4">
                    <!-- Statut -->
                    <div>
                        <span class="text-sm text-gray-500 block">Statut</span>
                        @if($loan->returned_at)
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                                Retourné
                            </span>
                        @elseif($loan->due_date < now())
                            <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-medium">
                                En retard
                            </span>
                        @else
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                                En cours
                            </span>
                        @endif
                    </div>

                    <!-- Dates -->
                    <div>
                        <span class="text-sm text-gray-500 block">Date d'emprunt</span>
                        <p class="font-medium">{{ $loan->created_at->format('d/m/Y H:i') }}</p>
                    </div>

                    <div>
                        <span class="text-sm text-gray-500 block">Date de retour prévue</span>
                        <p class="font-medium {{ $loan->due_date < now() && !$loan->returned_at ? 'text-red-600' : '' }}">
                            {{ \Carbon\Carbon::parse($loan->due_date)->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    @if($loan->returned_at)
                    <div>
                        <span class="text-sm text-gray-500 block">Date de retour effective</span>
                        <p class="font-medium text-green-600">{{ \Carbon\Carbon::parse($loan->returned_at)->format('d/m/Y H:i') }}</p>
                    </div>
                    @endif

                    <!-- Calcul des jours -->
@if(!$loan->returned_at)
    @php
        $daysDiff = now()->diffInDays(\Carbon\Carbon::parse($loan->due_date), false);
        $daysDiffRounded = round($daysDiff); // Arrondit à l'entier le plus proche
    @endphp
    <div class="pt-4 border-t">
        @if($daysDiff > 0)
            <div class="bg-green-50 p-4 rounded-lg">
                <p class="text-green-700 font-medium text-center">
                    <span class="block text-2xl font-bold">{{ $daysDiffRounded }}</span>
                    <span class="text-sm">jour(s) restant(s)</span>
                </p>
            </div>
        @elseif($daysDiff < 0)
            <div class="bg-red-50 p-4 rounded-lg">
                <p class="text-red-700 font-medium text-center">
                    <span class="block text-2xl font-bold">{{ abs($daysDiffRounded) }}</span>
                    <span class="text-sm">jour(s) de retard</span>
                </p>
            </div>
        @else
            <div class="bg-yellow-50 p-4 rounded-lg">
                <p class="text-yellow-700 font-medium text-center">
                    <span class="block text-lg">À rendre aujourd'hui</span>
                </p>
            </div>
        @endif
    </div>
@endif
                    <!-- ID -->
                    <div class="pt-4 border-t text-xs text-gray-400">
                        ID de l'emprunt: {{ $loan->id }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
