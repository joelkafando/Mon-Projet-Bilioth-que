@extends('layouts.app')

@section('title', $book->title)

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="p-8">
            <div class="flex justify-between items-start mb-6">
                <h1 class="text-3xl font-bold">{{ $book->title }}</h1>
                <div class="space-x-2">
                    <a href="{{ route('admin.books.edit', $book) }}" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
                        <i class="fas fa-edit mr-2"></i>Modifier
                    </a>
                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700" onclick="return confirm('Supprimer ce livre ?')">
                            <i class="fas fa-trash mr-2"></i>Supprimer
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    @if($book->cover_image)
                        <img src="{{ Storage::url($book->cover_image) }}" alt="{{ $book->title }}" class="w-full rounded-lg shadow">
                    @else
                        <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                            <i class="fas fa-book text-4xl text-gray-400"></i>
                        </div>
                    @endif
                </div>
                
                <div class="md:col-span-2">
                    <dl class="grid grid-cols-2 gap-4">
                        <div>
                            <dt class="text-gray-500">Auteur</dt>
                            <dd class="font-semibold">{{ $book->author }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">ISBN</dt>
                            <dd class="font-semibold">{{ $book->isbn }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Catégorie</dt>
                            <dd class="font-semibold">{{ $book->category?->name ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Type</dt>
                            <dd class="font-semibold">
                                @if($book->type == 'digital')
                                    <span class="text-purple-600">Numérique</span>
                                @else
                                    <span class="text-green-600">Physique</span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Année</dt>
                            <dd class="font-semibold">{{ $book->published_year ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Éditeur</dt>
                            <dd class="font-semibold">{{ $book->publisher ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Exemplaires</dt>
                            <dd class="font-semibold">{{ $book->available_copies }}/{{ $book->total_copies }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Emprunts</dt>
                            <dd class="font-semibold">{{ $totalLoans ?? 0 }}</dd>
                        </div>
                    </dl>
                    
                    @if($book->description)
                        <div class="mt-6">
                            <h3 class="text-lg font-semibold mb-2">Description</h3>
                            <p class="text-gray-700">{{ $book->description }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection