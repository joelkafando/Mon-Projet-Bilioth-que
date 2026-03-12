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
                    <a href="{{ route('digital.download', $loan->access_token) }}" 
                       target="_blank"
                       class="bg-white text-blue-600 px-4 py-2 rounded-lg hover:bg-blue-50 transition flex items-center font-medium">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Télécharger
                    </a>
                </div>
            </div>
        </div>

        <!-- Barre d'outils du lecteur -->
        <div class="bg-gray-50 px-6 py-3 border-b flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center space-x-3">
                <button onclick="window.print()" class="text-gray-600 hover:text-gray-900" title="Imprimer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                </button>
                <button onclick="toggleFullScreen()" class="text-gray-600 hover:text-gray-900" title="Plein écran">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                    </svg>
                </button>
            </div>
            <div class="text-sm text-gray-500">
                <i class="fas fa-info-circle mr-1"></i>
                Pour une meilleure expérience, utilisez la vue plein écran
            </div>
        </div>

        <!-- Zone de lecture principale -->
        <div class="bg-gray-900 p-4" style="min-height: 600px;">
            @if($book->is_external)
                <!-- Cas 1 : Livre avec URL externe (Gallica, Gutenberg, etc.) -->
                <div class="relative w-full h-full" style="height: 700px;">
                    <iframe src="{{ $book->external_url }}" 
                            class="w-full h-full rounded-lg"
                            style="border: none; background: white;"
                            sandbox="allow-scripts allow-same-origin allow-forms allow-popups allow-top-navigation"
                            allowfullscreen
                            webkitallowfullscreen
                            mozallowfullscreen>
                        <p class="text-white text-center p-8">
                            Votre navigateur ne supporte pas les iframes. 
                            <a href="{{ $book->external_url }}" target="_blank" class="text-blue-400 underline">
                                Cliquez ici pour ouvrir le livre
                            </a>
                        </p>
                    </iframe>
                </div>
            @else
                <!-- Cas 2 : Livre uploadé (PDF) avec PDF.js -->
                <div class="relative w-full h-full" style="height: 700px;">
                    <iframe src="{{ asset('assets/pdfjs/web/viewer.html') }}?file={{ urlencode(route('digital.stream', $loan->access_token)) }}"
                            class="w-full h-full rounded-lg"
                            style="border: none; background: white;"
                            allowfullscreen
                            webkitallowfullscreen
                            mozallowfullscreen>
                    </iframe>
                </div>
            @endif
        </div>

        <!-- Pied de page avec informations légales -->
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
// Compte à rebours en temps réel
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

// Mise à jour toutes les minutes
setInterval(updateCountdown, 60000);
updateCountdown();

// Fonction plein écran
function toggleFullScreen() {
    const iframe = document.querySelector('iframe');
    if (!document.fullscreenElement) {
        if (iframe.requestFullscreen) {
            iframe.requestFullscreen();
        } else if (iframe.webkitRequestFullscreen) {
            iframe.webkitRequestFullscreen();
        } else if (iframe.msRequestFullscreen) {
            iframe.msRequestFullscreen();
        }
    } else {
        if (document.exitFullscreen) {
            document.exitFullscreen();
        }
    }
}

// Gestion des erreurs d'iframe
window.addEventListener('error', function(e) {
    if (e.target.tagName === 'IFRAME') {
        console.log('Erreur de chargement de l\'iframe');
        e.target.style.display = 'none';
        e.target.insertAdjacentHTML('afterend', `
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-4" role="alert">
                <p class="font-bold">Impossible de charger le livre</p>
                <p>Le livre peut être protégé contre l'affichage dans un cadre. 
                   <a href="${e.target.src}" target="_blank" class="underline font-bold">Cliquez ici pour l'ouvrir dans un nouvel onglet</a>
                </p>
            </div>
        `);
    }
}, true);
</script>
@endpush

@push('styles')
<style>
    /* Personnalisation du scrollbar pour le lecteur */
    .bg-gray-900::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    .bg-gray-900::-webkit-scrollbar-track {
        background: #2d3748;
    }
    
    .bg-gray-900::-webkit-scrollbar-thumb {
        background: #4a5568;
        border-radius: 4px;
    }
    
    .bg-gray-900::-webkit-scrollbar-thumb:hover {
        background: #718096;
    }
    
    /* Animation pour le compte à rebours */
    #countdown {
        transition: all 0.3s ease;
    }
    
    #countdown:hover {
        transform: scale(1.05);
    }
</style>
@endpush
