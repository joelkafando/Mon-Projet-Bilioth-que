@extends('layouts.app')

@section('title', $book->title . ' - Lecture en ligne')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- En-tête avec informations -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between text-white">
                <div>
                    <h1 class="text-2xl font-bold">{{ $book->title }}</h1>
                    <p class="text-blue-100">par {{ $book->author }}</p>
                </div>
                <div class="mt-3 md:mt-0 flex items-center space-x-4">
                    <!-- Compte à rebours -->
                    <div class="bg-white bg-opacity-20 rounded-lg px-4 py-2">
                        <div class="text-xs text-blue-100">Expire dans</div>
                        <div class="font-mono text-xl font-bold" id="countdown">
                            {{ $loan->expires_at->diffInDays(now()) }}j 
                            {{ $loan->expires_at->diffInHours(now()) % 24 }}h
                        </div>
                    </div>
                    
                    <!-- Bouton téléchargement -->
                    <a href="{{ $book->external_url }}" 
                       target="_blank"
                       class="bg-white text-blue-600 px-4 py-2 rounded-lg hover:bg-blue-50 transition flex items-center font-medium">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Télécharger / Lire
                    </a>
                </div>
            </div>
        </div>

        <!-- Barre d'outils -->
        <div class="bg-gray-50 px-6 py-3 border-b flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center space-x-3">
                <a href="{{ $book->external_url }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
                <button onclick="window.print()" class="text-gray-600 hover:text-gray-900" title="Imprimer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                </button>
            </div>
            <div class="text-sm text-gray-500">
                <i class="fas fa-external-link-alt mr-1"></i>
                Livre hébergé sur un site externe
            </div>
        </div>

        <!-- Zone de lecture - Version sans iframe -->
<div class="bg-gray-900 p-4" style="min-height: 600px;">
    <div class="relative w-full h-full flex items-center justify-center" style="height: 700px;">
        <div class="bg-white rounded-xl shadow-2xl p-8 max-w-2xl w-full mx-4">
            <!-- Icône -->
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-yellow-100 rounded-full mb-4">
                    <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Livre hébergé sur un site externe</h2>
                <p class="text-gray-600 mb-2">
                    <span class="font-semibold">{{ $book->title }}</span> - {{ $book->author }}
                </p>
                <p class="text-sm text-gray-500 mb-6">
                    Site : <span class="font-mono bg-gray-100 px-2 py-1 rounded">{{ parse_url($book->external_url, PHP_URL_HOST) }}</span>
                </p>
            </div>

            <!-- Avertissement -->
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">
                            <strong>Note de sécurité :</strong> Ce site externe ne permet pas l'affichage dans un cadre intégré. 
                            Vous devez l'ouvrir dans une nouvelle fenêtre.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Boutons d'action -->
            <div class="space-y-3">
                <a href="{{ $book->external_url }}" 
                   target="_blank"
                   class="flex items-center justify-center w-full px-6 py-4 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition transform hover:scale-105">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    <span class="text-lg font-medium">Ouvrir le livre dans un nouvel onglet</span>
                </a>

                <p class="text-xs text-center text-gray-400">
                    En cliquant, vous serez redirigé vers {{ parse_url($book->external_url, PHP_URL_HOST) }}<br>
                    L'emprunt expirera le {{ $loan->expires_at->format('d/m/Y à H:i') }}
                </p>

                <div class="pt-4 flex justify-center space-x-4">
                    <a href="{{ route('catalogue.show', $book) }}" 
                       class="text-sm text-gray-500 hover:text-gray-700 transition">
                        ← Retour au livre
                    </a>
                    <span class="text-gray-300">|</span>
                    <a href="{{ route('member.digital-loans') }}" 
                       class="text-sm text-gray-500 hover:text-gray-700 transition">
                        Mes emprunts →
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

        <!-- Pied de page -->
        <div class="bg-gray-50 px-6 py-4 border-t text-sm text-gray-600">
            <div class="flex flex-wrap justify-between items-center">
                <div>
                    <i class="fas fa-copyright mr-1"></i>
                    Usage strictement personnel - Emprunt valable jusqu'au {{ $loan->expires_at->format('d/m/Y à H:i') }}
                </div>
                <div class="flex space-x-4 mt-2 sm:mt-0">
                    <a href="{{ route('catalogue.show', $book) }}" class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-arrow-left mr-1"></i>Retour au livre
                    </a>
                    <a href="{{ route('member.digital-loans') }}" class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-list mr-1"></i>Mes emprunts
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// =============================================
// COMPTE À REBOURS
// =============================================
function updateCountdown() {
    const expiresAt = new Date('{{ $loan->expires_at->toIso8601String() }}').getTime();
    const now = new Date().getTime();
    const distance = expiresAt - now;
    
    if (distance < 0) {
        document.getElementById('countdown').innerHTML = 'Expiré';
        return;
    }
    
    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    
    document.getElementById('countdown').innerHTML = days + 'j ' + hours + 'h ' + minutes + 'm';
}

setInterval(updateCountdown, 60000);
updateCountdown();
</script>
@endpush
