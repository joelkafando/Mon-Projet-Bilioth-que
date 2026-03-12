@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="max-w-md mx-auto px-4">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-2xl font-bold mb-6 text-center">Inscription</h1>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf

            <!-- Nom complet -->
            <div class="mb-4">
                <label for="name" class="block text-gray-700 mb-2">Nom complet <span class="text-red-500">*</span></label>
                <input type="text" 
                       name="name" 
                       id="name" 
                       value="{{ old('name') }}"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror"
                       placeholder="Jean Dupont"
                       pattern="[a-zA-Z\s\-À-ÿ]+"
                       title="Lettres et espaces uniquement"
                       required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-gray-400 text-xs mt-1">Lettres et espaces uniquement</p>
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="block text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                <input type="email" 
                       name="email" 
                       id="email" 
                       value="{{ old('email') }}"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror"
                       placeholder="exemple@email.com"
                       pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                       title="Entrez un email valide (ex: nom@domaine.com)"
                       required>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Mot de passe -->
            <div class="mb-4">
                <label for="password" class="block text-gray-700 mb-2">Mot de passe <span class="text-red-500">*</span></label>
                <input type="password" 
                       name="password" 
                       id="password"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('password') border-red-500 @enderror"
                       placeholder="••••••••"
                       minlength="8"
                       required>
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <div class="mt-2 text-xs text-gray-500" id="password-strength">
                    <p>Le mot de passe doit contenir :</p>
                    <ul class="list-disc list-inside mt-1 space-y-1">
                        <li class="password-requirement" data-requirement="length">✓ Au moins 8 caractères</li>
                        <li class="password-requirement" data-requirement="lowercase">✓ Une lettre minuscule</li>
                        <li class="password-requirement" data-requirement="uppercase">✓ Une lettre majuscule</li>
                        <li class="password-requirement" data-requirement="number">✓ Un chiffre</li>
                        <li class="password-requirement" data-requirement="special">✓ Un caractère spécial (@$!%*?&)</li>
                    </ul>
                </div>
            </div>

            <!-- Confirmation mot de passe -->
            <div class="mb-4">
                <label for="password_confirmation" class="block text-gray-700 mb-2">Confirmer le mot de passe <span class="text-red-500">*</span></label>
                <input type="password" 
                       name="password_confirmation" 
                       id="password_confirmation"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                       placeholder="••••••••"
                       minlength="8"
                       required>
                <div id="password-match" class="text-sm mt-1 hidden"></div>
            </div>

            <!-- Téléphone -->
            <div class="mb-4">
                <label for="phone" class="block text-gray-700 mb-2">Téléphone <span class="text-gray-400 text-sm">(optionnel)</span></label>
                <input type="tel" 
                       name="phone" 
                       id="phone" 
                       value="{{ old('phone') }}"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('phone') border-red-500 @enderror"
                       placeholder="+226 00 00 00 00 ou 00000000"
                       pattern="[0-9+\-\s()]+"
                       title="Chiffres, espaces, +, -, () uniquement">
                @error('phone')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-gray-400 text-xs mt-1">Format: +226XXXXXXXX ou XXXXXXXXX (8 chiffres)</p>
            </div>

            <!-- Adresse -->
            <div class="mb-4">
                <label for="address" class="block text-gray-700 mb-2">Adresse <span class="text-gray-400 text-sm">(optionnel)</span></label>
                <textarea name="address" 
                          id="address" 
                          rows="2"
                          class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('address') border-red-500 @enderror">{{ old('address') }}</textarea>
                @error('address')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Conditions -->
            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" name="terms" required class="mr-2">
                    <span class="text-sm text-gray-600">
                        J'accepte les <a href="#" class="text-blue-600 hover:underline">conditions d'utilisation</a>
                    </span>
                </label>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 mb-4 transition disabled:opacity-50 disabled:cursor-not-allowed" id="submitBtn">
                S'inscrire
            </button>

            <p class="text-center text-gray-600">
                Déjà inscrit ? 
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Se connecter</a>
            </p>
        </form>
    </div>
</div>

@push('scripts')
<script>
// Vérification en temps réel du mot de passe
const password = document.getElementById('password');
const confirmPassword = document.getElementById('password_confirmation');
const submitBtn = document.getElementById('submitBtn');

// Fonction de validation du mot de passe
function validatePassword() {
    const value = password.value;
    const requirements = {
        length: value.length >= 8,
        lowercase: /[a-z]/.test(value),
        uppercase: /[A-Z]/.test(value),
        number: /\d/.test(value),
        special: /[@$!%*?&]/.test(value)
    };

    // Mettre à jour l'affichage des exigences
    document.querySelectorAll('.password-requirement').forEach(el => {
        const req = el.dataset.requirement;
        if (requirements[req]) {
            el.classList.add('text-green-600');
            el.classList.remove('text-gray-500');
        } else {
            el.classList.add('text-gray-500');
            el.classList.remove('text-green-600');
        }
    });

    return Object.values(requirements).every(Boolean);
}

// Vérifier la correspondance des mots de passe
function checkPasswordMatch() {
    const matchDiv = document.getElementById('password-match');
    if (confirmPassword.value) {
        if (password.value === confirmPassword.value) {
            matchDiv.textContent = '✓ Les mots de passe correspondent';
            matchDiv.className = 'text-green-600 text-sm mt-1';
            matchDiv.classList.remove('hidden');
            return true;
        } else {
            matchDiv.textContent = '✗ Les mots de passe ne correspondent pas';
            matchDiv.className = 'text-red-600 text-sm mt-1';
            matchDiv.classList.remove('hidden');
            return false;
        }
    } else {
        matchDiv.classList.add('hidden');
        return false;
    }
}

// Événements
password.addEventListener('input', function() {
    const isValid = validatePassword();
    checkPasswordMatch();
});

confirmPassword.addEventListener('input', checkPasswordMatch);

// Validation avant soumission
document.getElementById('registerForm').addEventListener('submit', function(e) {
    if (!validatePassword() || !checkPasswordMatch()) {
        e.preventDefault();
        alert('Veuillez corriger les erreurs dans le formulaire');
    }
});

// Validation du téléphone (format burkinabè)
document.getElementById('phone').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length === 8) {
        e.target.value = '+226 ' + value.replace(/(\d{2})(\d{2})(\d{2})(\d{2})/, '$1 $2 $3 $4');
    }
});
</script>

<style>
.password-requirement {
    transition: color 0.3s;
}
</style>
@endpush
@endsection