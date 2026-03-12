@extends('layouts.app')

@section('title', 'Dashboard Administrateur')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Dashboard Administrateur</h1>
        <div class="text-sm text-gray-600">
            Connecté en tant que <span class="font-semibold text-blue-600">Administrateur</span>
        </div>
    </div>

    <!-- Statistiques globales avec icônes -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Membres -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-full mr-4">
                    <i class="fas fa-users text-2xl text-green-600"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Membres</p>
                    <p class="text-3xl font-bold text-green-600">{{ $totalMembers ?? 0 }}</p>
                    <p class="text-xs text-gray-500 mt-1">
                        {{ $activeMembers ?? 0 }} actifs
                    </p>
                </div>
            </div>
        </div>

        <!-- Livres -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-full mr-4">
                    <i class="fas fa-book text-2xl text-blue-600"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Livres</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $totalBooks ?? 0 }}</p>
                    <p class="text-xs text-gray-500 mt-1">
                        {{ $totalPhysicalBooks ?? 0 }} physiques / {{ $totalDigitalBooks ?? 0 }} numériques
                    </p>
                </div>
            </div>
        </div>

        <!-- Emprunts en cours -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-full mr-4">
                    <i class="fas fa-hand-holding-heart text-2xl text-yellow-600"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Emprunts en cours</p>
                    <p class="text-3xl font-bold text-yellow-600">{{ $activeLoans ?? 0 }}</p>
                    <p class="text-xs text-red-600 mt-1">
                        {{ $overdueLoans ?? 0 }} en retard
                    </p>
                </div>
            </div>
        </div>

        <!-- Emprunts aujourd'hui -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-full mr-4">
                    <i class="fas fa-calendar-day text-2xl text-purple-600"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Emprunts aujourd'hui</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $loansToday ?? 0 }}</p>
                    <p class="text-xs text-gray-500 mt-1">
                        {{ $returnsToday ?? 0 }} retours
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Deux colonnes principales -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Derniers emprunts -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h2 class="text-xl font-semibold flex items-center">
                    <i class="fas fa-history text-blue-600 mr-2"></i>
                    Derniers emprunts
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Membre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Livre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($recentLoans ?? [] as $loan)
                            <tr>
                                <td class="px-6 py-4">{{ $loan->member->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4">{{ Str::limit($loan->book->title ?? 'N/A', 30) }}</td>
                                <td class="px-6 py-4">{{ $loan->borrowed_at ? $loan->borrowed_at->format('d/m/Y') : 'N/A' }}</td>
                                <td class="px-6 py-4">
                                    @if($loan->returned_at)
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Retourné</span>
                                    @elseif($loan->due_date && $loan->due_date < now())
                                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">En retard</span>
                                    @else
                                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">En cours</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                    Aucun emprunt récent
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="bg-gray-50 px-6 py-3 text-right">
                <a href="{{ route('admin.loans.index') }}" class="text-blue-600 hover:underline text-sm">
                    Voir tous les emprunts →
                </a>
            </div>
        </div>

        <!-- Emprunts en retard -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h2 class="text-xl font-semibold flex items-center">
                    <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
                    Emprunts en retard
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Membre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Livre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Retard</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($overdueLoans ?? [] as $loan)
                            <tr>
                                <td class="px-6 py-4">{{ $loan->member->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4">{{ Str::limit($loan->book->title ?? 'N/A', 30) }}</td>
                                <td class="px-6 py-4">
                                    <span class="text-red-600 font-semibold">
                                        {{ $loan->due_date ? now()->diffInDays($loan->due_date) : 0 }} jours
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-gray-500">
                                    Aucun emprunt en retard
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="bg-gray-50 px-6 py-3 text-right">
                <a href="{{ route('admin.loans.expired') }}" class="text-red-600 hover:underline text-sm">
                    Gérer les retards →
                </a>
            </div>
        </div>
    </div>

    <!-- Deuxième ligne -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Derniers inscrits -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h2 class="text-xl font-semibold flex items-center">
                    <i class="fas fa-user-plus text-green-600 mr-2"></i>
                    Derniers inscrits
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Inscrit le</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($recentMembers ?? [] as $member)
                            <tr>
                                <td class="px-6 py-4">{{ $member->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4">{{ $member->email ?? 'N/A' }}</td>
                                <td class="px-6 py-4">{{ $member->created_at ? $member->created_at->format('d/m/Y') : 'N/A' }}</td>
                                <td class="px-6 py-4">
                                    @if(isset($member->status) && $member->status == 'active')
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Actif</span>
                                    @else
                                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">Suspendu</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                    Aucun membre récent
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="bg-gray-50 px-6 py-3 text-right">
                <a href="{{ route('admin.members.index') }}" class="text-green-600 hover:underline text-sm">
                    Voir tous les membres →
                </a>
            </div>
        </div>

        <!-- Livres les plus empruntés -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h2 class="text-xl font-semibold flex items-center">
                    <i class="fas fa-chart-bar text-blue-600 mr-2"></i>
                    Livres les plus empruntés
                </h2>
            </div>
            <div class="p-4">
                @forelse($popularBooks ?? [] as $book)
                    <div class="flex justify-between items-center py-2 border-b last:border-0">
                        <div>
                            <p class="font-semibold">{{ $book->title ?? 'N/A' }}</p>
                            <p class="text-sm text-gray-600">{{ $book->author ?? 'N/A' }}</p>
                        </div>
                        <div class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
                            {{ $book->loans_count ?? 0 }} emprunts
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500 py-4">Aucune donnée disponible</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Section des membres problématiques (si nécessaire) -->
    @if(isset($problematicMembers) && $problematicMembers->count() > 0)
    <div class="mt-8">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b">
                <h2 class="text-xl font-semibold flex items-center">
                    <i class="fas fa-exclamation-circle text-red-600 mr-2"></i>
                    Membres avec retards
                </h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-4">
                @foreach($problematicMembers as $member)
                    <div class="border rounded-lg p-4 bg-red-50">
                        <p class="font-semibold">{{ $member->name ?? 'N/A' }}</p>
                        <p class="text-sm text-gray-600">{{ $member->email ?? 'N/A' }}</p>
                        <p class="text-sm mt-2">
                            <span class="text-red-600 font-bold">{{ $member->late_count ?? 0 }}</span> retard(s)
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>
@endsection