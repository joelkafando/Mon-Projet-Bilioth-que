@extends('layouts.app')

@section('title', 'Mon profil')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold mb-8">Mon profil</h1>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Informations personnelles -->
        <div class="mb-8">
            <h2 class="text-2xl font-semibold mb-4">Informations personnelles</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-gray-600 mb-1">Nom</p>
                    <p class="font-semibold">{{ $member->name }}</p>
                </div>
                <div>
                    <p class="text-gray-600 mb-1">Email</p>
                    <p class="font-semibold">{{ $member->email }}</p>
                </div>
                <div>
                    <p class="text-gray-600 mb-1">Téléphone</p>
                    <p class="font-semibold">{{ $member->phone ?? 'Non renseigné' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 mb-1">Adresse</p>
                    <p class="font-semibold">{{ $member->address ?? 'Non renseignée' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 mb-1">Membre depuis</p>
                    <p class="font-semibold">{{ $member->created_at->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-600 mb-1">Statut</p>
                    <p class="font-semibold {{ $member->status == 'active' ? 'text-green-600' : 'text-red-600' }}">
                        {{ $member->status == 'active' ? 'Actif' : 'Suspendu' }}
                    </p>
                </div>
            </div>

            <div class="mt-6 flex space-x-4">
                <a href="{{ route('profile.edit') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Modifier mes informations
                </a>
              <a href="{{ route('profile.change-password') }}" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700">
                   Changer mon mot de passe
             </a>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-blue-50 p-4 rounded-lg text-center">
                <p class="text-3xl font-bold text-blue-600">{{ $activeLoans->count() }}</p>
                <p class="text-gray-600">Emprunts en cours</p>
            </div>
            <div class="bg-yellow-50 p-4 rounded-lg text-center">
                <p class="text-3xl font-bold text-yellow-600">{{ $reservations->count() }}</p>
                <p class="text-gray-600">Réservations</p>
            </div>
            <div class="bg-green-50 p-4 rounded-lg text-center">
                <p class="text-3xl font-bold text-green-600">{{ $favorites->count() }}</p>
                <p class="text-gray-600">Favoris</p>
            </div>
        </div>

        <!-- Emprunts numériques -->
        @if($digitalLoans->count() > 0)
            <div class="mb-8">
                <h2 class="text-2xl font-semibold mb-4">Mes livres numériques</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($digitalLoans as $loan)
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <p class="font-semibold">{{ $loan->book->title }}</p>
                            <p class="text-sm text-gray-600">Expire le {{ $loan->expires_at->format('d/m/Y') }}</p>
                            <a href="{{ route('catalogue.read', $loan->book) }}" class="text-purple-600 hover:underline text-sm">
                                Lire en ligne
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Derniers emprunts -->
        @if($activeLoans->count() > 0)
            <div>
                <h2 class="text-2xl font-semibold mb-4">Emprunts récents</h2>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left">Livre</th>
                                <th class="px-4 py-2 text-left">Emprunté le</th>
                                <th class="px-4 py-2 text-left">Retour prévu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activeLoans->take(5) as $loan)
                                <tr class="border-t">
                                    <td class="px-4 py-2">{{ $loan->book->title }}</td>
                                    <td class="px-4 py-2">{{ $loan->borrowed_at->format('d/m/Y') }}</td>
                                    <td class="px-4 py-2">{{ $loan->due_date->format('d/m/Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection