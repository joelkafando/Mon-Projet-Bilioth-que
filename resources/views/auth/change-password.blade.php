@extends('layouts.app')

@section('title', 'Changer mon mot de passe')

@section('content')
<div class="max-w-2xl mx-auto px-4">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold mb-8">Changer mon mot de passe</h1>

        <form method="POST" action="{{ route('profile.password') }}">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Mot de passe actuel</label>
                <input type="password" name="current_password" required 
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('current_password') border-red-500 @enderror">
                @error('current_password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Nouveau mot de passe</label>
                <input type="password" name="new_password" required 
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('new_password') border-red-500 @enderror">
                @error('new_password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Confirmer le mot de passe</label>
                <input type="password" name="new_password_confirmation" required 
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex space-x-4">
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                    Changer le mot de passe
                </button>
                <a href="{{ route('profile') }}" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
