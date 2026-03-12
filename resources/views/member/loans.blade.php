@extends('layouts.app')

@section('title', 'Mes emprunts')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Mes emprunts</h1>
        <p class="text-gray-600 mt-2">Gérez vos emprunts de livres physiques</p>
    </div>

    <!-- Emprunts en cours -->
    <h2 class="text-2xl font-bold mb-4 text-gray-800">Emprunts en cours</h2>
    <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Livre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date emprunt</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Retour prévu</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($activeLoans as $loan)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <a href="{{ route('catalogue.show', $loan->book) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                {{ $loan->book->title }}
                            </a>
                            <p class="text-sm text-gray-500">{{ $loan->book->author }}</p>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ \Carbon\Carbon::parse($loan->borrowed_at)->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span class="{{ $loan->due_date < now() ? 'text-red-600 font-bold' : 'text-gray-600' }}">
                                {{ \Carbon\Carbon::parse($loan->due_date)->format('d/m/Y') }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($loan->due_date < now())
                                <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                                    En retard
                                </span>
                            @else
                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                                    En cours
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-3">
                                @if($loan->due_date > now() && !$loan->book->isDigital())
                                    <form action="{{ route('loans.extend', $loan) }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                                class="text-blue-600 hover:text-blue-800 text-sm font-medium"
                                                onclick="return confirm('Prolonger cet emprunt de 7 jours ?')">
                                            <i class="fas fa-clock mr-1"></i>Prolonger
                                        </button>
                                    </form>
                                @endif
                                
                                @if(!$loan->isReturned())
                                    <form action="{{ route('loans.cancel', $loan) }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                                class="text-red-600 hover:text-red-800 text-sm font-medium"
                                                onclick="return confirm('Annuler cet emprunt ? Le livre sera retourné immédiatement.')">
                                            <i class="fas fa-times-circle mr-1"></i>Annuler
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <p class="text-lg">Aucun emprunt en cours</p>
                            <p class="text-sm text-gray-400 mt-1">Explorez le catalogue pour emprunter des livres</p>
                            <a href="{{ route('catalogue.index') }}" class="mt-4 inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                                Voir le catalogue
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Historique des emprunts -->
    <h2 class="text-2xl font-bold mb-4 text-gray-800">Historique des emprunts</h2>
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Livre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Auteur</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Emprunté le</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Retourné le</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pénalité</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($historyLoans as $loan)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <a href="{{ route('catalogue.show', $loan->book) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                {{ $loan->book->title }}
                            </a>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $loan->book->author }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ \Carbon\Carbon::parse($loan->borrowed_at)->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ \Carbon\Carbon::parse($loan->returned_at)->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @if($loan->penalty_amount > 0)
                                <span class="text-red-600 font-semibold">{{ number_format($loan->penalty_amount, 0) }} FCFA</span>
                            @else
                                <span class="text-green-600">Aucune</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-history text-4xl text-gray-300 mb-2"></i>
                            <p>Aucun historique d'emprunt</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        <!-- Pagination -->
        @if($historyLoans->hasPages())
        <div class="px-6 py-4 border-t bg-gray-50">
            {{ $historyLoans->links() }}
        </div>
        @endif
    </div>

    <!-- Lien rapide vers les livres numériques -->
    <div class="mt-8 text-center">
        <p class="text-gray-600">
            Vous cherchez des livres numériques ?
            <a href="{{ route('member.digital-loans') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                Voir mes emprunts numériques
            </a>
        </p>
    </div>
</div>
@endsection