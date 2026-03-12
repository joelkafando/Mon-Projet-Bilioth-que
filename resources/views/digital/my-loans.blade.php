@extends('layouts.app')

@section('title', 'Mes emprunts numériques')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Mes emprunts numériques</h1>
        <p class="text-gray-600 mt-2">Gérez vos livres numériques empruntés</p>
    </div>

    <!-- Emprunts actifs -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4">
            <h2 class="text-xl font-semibold text-white flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Emprunts en cours ({{ $activeLoans->count() }})
            </h2>
        </div>

        @if($activeLoans->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6">
                @foreach($activeLoans as $loan)
                    <div class="border rounded-lg overflow-hidden hover:shadow-lg transition">
                        <!-- Couverture du livre -->
                        <div class="h-40 bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center relative">
                            @if($loan->book->cover_image)
                                <img src="{{ Storage::url($loan->book->cover_image) }}" 
                                     alt="{{ $loan->book->title }}"
                                     class="w-full h-full object-cover">
                            @else
                                <i class="fas fa-book text-5xl text-blue-300"></i>
                            @endif
                            
                            <!-- Badge jours restants -->
                            <div class="absolute top-2 right-2 bg-white rounded-full px-3 py-1 text-sm font-semibold shadow">
                                @if($loan->expires_at->diffInDays(now()) > 0)
                                    {{ $loan->expires_at->diffInDays(now()) }}j restants
                                @else
                                    {{ $loan->expires_at->diffInHours(now()) }}h restantes
                                @endif
                            </div>
                        </div>

                        <!-- Infos du livre -->
                        <div class="p-4">
                            <h3 class="font-bold text-lg mb-1">{{ $loan->book->title }}</h3>
                            <p class="text-gray-600 text-sm mb-2">{{ $loan->book->author }}</p>
                            
                            <!-- Barre de progression -->
                            <div class="mb-3">
                                <div class="flex justify-between text-xs text-gray-500 mb-1">
                                    <span>Expire le</span>
                                    <span>{{ $loan->expires_at->format('d/m/Y H:i') }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    @php
                                        $total = $loan->created_at->diffInDays($loan->expires_at);
                                        $elapsed = $loan->created_at->diffInDays(now());
                                        $progress = min(100, ($elapsed / $total) * 100);
                                    @endphp
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $progress }}%"></div>
                                </div>
                            </div>

                            <!-- Boutons d'action -->
                            <div class="flex space-x-2">
                                <a href="{{ route('digital.read', $loan->access_token) }}" 
                                   class="flex-1 bg-blue-600 text-white text-center px-3 py-2 rounded-lg text-sm hover:bg-blue-700 transition">
                                    <i class="fas fa-book-open mr-1"></i> Lire
                                </a>
                                
                                @if($loan->book->is_external)
                                    <a href="{{ $loan->book->external_url }}" target="_blank"
                                       class="flex-1 bg-green-600 text-white text-center px-3 py-2 rounded-lg text-sm hover:bg-green-700 transition">
                                        <i class="fas fa-external-link-alt mr-1"></i> URL
                                    </a>
                                @endif
                                
                                <form action="{{ route('digital.revoke', $loan) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="bg-red-100 text-red-600 px-3 py-2 rounded-lg text-sm hover:bg-red-200 transition"
                                            onclick="return confirm('Êtes-vous sûr de vouloir retourner ce livre ?')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">Aucun emprunt en cours</h3>
                <p class="mt-2 text-gray-500">Explorez le catalogue pour emprunter des livres numériques.</p>
                <a href="{{ route('catalogue.index') }}" class="mt-4 inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-search mr-2"></i>Explorer le catalogue
                </a>
            </div>
        @endif
    </div>

    <!-- Historique des emprunts expirés -->
    @if($expiredLoans->count() > 0)
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b">
            <h2 class="text-xl font-semibold text-gray-800 flex items-center">
                <svg class="w-6 h-6 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Historique des emprunts
            </h2>
        </div>

        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Livre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Auteur</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Emprunté le</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Expiré le</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($expiredLoans as $loan)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap font-medium">{{ $loan->book->title }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $loan->book->author }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $loan->created_at->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $loan->expires_at->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($loan->is_active && $loan->expires_at->isPast())
                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">Expiré</span>
                        @else
                            <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded-full text-xs">Retourné</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if(method_exists($expiredLoans, 'links'))
        <div class="px-6 py-4 border-t">
            {{ $expiredLoans->links() }}
        </div>
        @endif
    </div>
    @endif
</div>
@endsection
