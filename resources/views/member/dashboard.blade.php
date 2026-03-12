@extends('layouts.app')

@section('title', 'Mon Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <h1 class="text-3xl font-bold mb-8">Bonjour, {{ $member->name }}</h1>

    <!-- Statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-blue-50 p-4 rounded-lg">
            <p class="text-2xl font-bold text-blue-600">{{ $activeLoans->count() }}</p>
            <p class="text-gray-600">Emprunts en cours</p>
        </div>
        <div class="bg-yellow-50 p-4 rounded-lg">
            <p class="text-2xl font-bold text-yellow-600">{{ $pendingReservations->count() }}</p>
            <p class="text-gray-600">Réservations</p>
        </div>
        <div class="bg-green-50 p-4 rounded-lg">
            <p class="text-2xl font-bold text-green-600">{{ $favorites->count() }}</p>
            <p class="text-gray-600">Favoris</p>
        </div>
        <div class="bg-purple-50 p-4 rounded-lg">
            <p class="text-2xl font-bold text-purple-600">{{ $activeDigitalLoans }}</p>
            <p class="text-gray-600">Emprunts numériques</p>
        </div>
    </div>

    <!-- Emprunts en cours -->
    <h2 class="text-2xl font-bold mb-4">Emprunts en cours</h2>
    <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Livre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date emprunt</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Retour prévu</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($activeLoans as $loan)
                    <tr>
                        <td class="px-6 py-4">
                            <a href="{{ route('catalogue.show', $loan->book) }}" class="text-blue-600 hover:underline">
                                {{ $loan->book->title }}
                            </a>
                        </td>
                        <td class="px-6 py-4">{{ $loan->borrowed_at->format('d/m/Y') }}</td>
                        <td class="px-6 py-4">{{ $loan->due_date->format('d/m/Y') }}</td>
                        <td class="px-6 py-4">
                            @if($loan->due_date < now())
                                <span class="text-red-600">En retard</span>
                            @else
                                <span class="text-green-600">En cours</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                            Aucun emprunt en cours
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Réservations -->
    <h2 class="text-2xl font-bold mb-4">Réservations en attente</h2>
    <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Livre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date réservation</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Expire le</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($pendingReservations as $reservation)
                    <tr>
                        <td class="px-6 py-4">
                            <a href="{{ route('catalogue.show', $reservation->book) }}" class="text-blue-600 hover:underline">
                                {{ $reservation->book->title }}
                            </a>
                        </td>
                        <td class="px-6 py-4">{{ $reservation->created_at->format('d/m/Y') }}</td>
                        <td class="px-6 py-4">{{ $reservation->expires_at->format('d/m/Y') }}</td>
                        <td class="px-6 py-4">
                            @if($reservation->status == 'notified')
                                <span class="text-green-600">Disponible</span>
                            @else
                                <span class="text-yellow-600">En attente</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                            Aucune réservation en cours
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection