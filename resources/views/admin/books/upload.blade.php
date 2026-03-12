@extends('layouts.app')

@section('title', 'Upload de fichier pour livre existant')

@section('content')
<div class="max-w-3xl mx-auto px-4">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold mb-8">Upload de fichier pour livre existant</h1>
        
        <form method="POST" action="{{ route('admin.books.upload.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-6">
                <label class="block text-gray-700 mb-2">Sélectionner un livre *</label>
                <select name="book_id" required class="w-full px-4 py-2 border rounded-lg">
                    <option value="">Choisir un livre</option>
                    @foreach($booksWithoutFile as $book)
                        <option value="{{ $book->id }}">{{ $book->title }} - {{ $book->author }} (ISBN: {{ $book->isbn }})</option>
                    @endforeach
                </select>
                @if($booksWithoutFile->isEmpty())
                    <p class="text-yellow-600 text-sm mt-2">
                        Tous les livres numériques ont déjà un fichier.
                    </p>
                @endif
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-700 mb-2">Fichier PDF * (max 20MB)</label>
                <input type="file" name="pdf_file" accept=".pdf" required
                       class="w-full px-4 py-2 border rounded-lg">
                <p class="text-sm text-gray-500 mt-1">Formats acceptés : PDF uniquement</p>
            </div>
            
            <div class="flex space-x-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Uploader le fichier
                </button>
                <a href="{{ route('admin.books.digital') }}" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection