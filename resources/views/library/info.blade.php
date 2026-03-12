@extends('layouts.app')

@section('title', 'Informations de la bibliothèque')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold mb-8">{{ $library['name'] }}</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Coordonnées -->
            <div>
                <h2 class="text-xl font-semibold mb-4">Coordonnées</h2>
                <div class="space-y-3">
                    <p class="flex items-center">
                        <i class="fas fa-map-marker-alt text-blue-600 w-5 mr-3"></i>
                        <span>{{ $library['address'] }}, {{ $library['city'] }}</span>
                    </p>
                    <p class="flex items-center">
                        <i class="fas fa-phone text-blue-600 w-5 mr-3"></i>
                        <span>{{ $library['phone'] }}</span>
                    </p>
                    <p class="flex items-center">
                        <i class="fas fa-envelope text-blue-600 w-5 mr-3"></i>
                        <span>{{ $library['email'] }}</span>
                    </p>
                </div>
            </div>

            <!-- Horaires -->
            <div>
                <h2 class="text-xl font-semibold mb-4">Horaires d'ouverture</h2>
                <div class="space-y-2">
                    @foreach($library['hours'] as $day => $hours)
                        <div class="flex justify-between border-b pb-1">
                            <span class="font-medium">{{ $day }}</span>
                            <span class="text-gray-600">{{ $hours }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Carte (optionnel) -->
        <div class="mt-8">
            <h2 class="text-xl font-semibold mb-4">Nous trouver</h2>
            <div class="bg-gray-200 h-80 rounded-lg flex items-center justify-center">
                <iframe 
                    width="100%" 
                    height="100%" 
                    frameborder="0" 
                    scrolling="no" 
                    marginheight="0" 
                    marginwidth="0"
                    src="https://maps.google.com/maps?q=Ouagadougou&t=&z=13&ie=UTF8&iwloc=&output=embed">
                </iframe>
            </div>
        </div>

        <!-- Bouton retour -->
        <div class="mt-8 text-center">
            <a href="{{ route('home') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                <i class="fas fa-arrow-left mr-2"></i>Retour à l'accueil
            </a>
        </div>
    </div>
</div>
@endsection
