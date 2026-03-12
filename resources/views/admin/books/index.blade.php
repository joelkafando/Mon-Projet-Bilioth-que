@extends('layouts.app')

@section('title', 'Gestion des livres')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Gestion des livres</h1>
        <a href="{{ route('admin.books.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i>Ajouter un livre
        </a>
    </div>

    <!-- Tableau des livres -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Titre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Auteur</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ISBN</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Disponibles</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($books ?? [] as $book)
                <tr>
                    <td class="px-6 py-4">{{ $book->title }}</td>
                    <td class="px-6 py-4">{{ $book->author }}</td>
                    <td class="px-6 py-4">{{ $book->isbn }}</td>
                    <td class="px-6 py-4">
                        @if($book->type == 'digital')
                            <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-xs">Numérique</span>
                        @else
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Physique</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">{{ $book->available_copies }}/{{ $book->total_copies }}</td>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.books.show', $book) }}" class="text-blue-600 hover:text-blue-900 mr-2">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.books.edit', $book) }}" class="text-yellow-600 hover:text-yellow-900 mr-2">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Supprimer ce livre ?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                        Aucun livre trouvé
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        @if(isset($books) && method_exists($books, 'links'))
        <div class="px-6 py-4">
            {{ $books->links() }}
        </div>
        @endif
    </div>
</div>
@endsection