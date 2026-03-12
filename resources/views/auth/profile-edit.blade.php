@extends('layouts.app')

@section('title', 'Modifier mon profil')

@section('content')
<div class="max-w-2xl mx-auto px-4">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold mb-8">Modifier mon profil</h1>

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Nom</label>
                <input type="text" name="name" value="{{ $member->name }}" 
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Téléphone</label>
                <input type="text" name="phone" value="{{ $member->phone }}" 
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Adresse</label>
                <textarea name="address" rows="3" 
                          class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">{{ $member->address }}</textarea>
            </div>

            <div class="flex space-x-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Mettre à jour
                </button>
                <a href="{{ route('profile') }}" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
