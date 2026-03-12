<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Bibliothèque Universitaire')</title>
    
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Styles personnalisés -->
    @stack('styles')
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">
                        <i class="fas fa-book mr-2"></i>BiblioTech
                    </a>
                </div>

                <!-- Liens principaux (publics) -->
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 transition">
                        Accueil
                    </a>
                    <a href="{{ route('catalogue.index') }}" class="text-gray-700 hover:text-blue-600 transition">
                        Catalogue
                    </a>
                    <a href="{{ route('library.info') }}" class="text-gray-700 hover:text-blue-600 transition">
                        Bibliothèque
                    </a>
                </div>

                <!-- Menu utilisateur et admin -->
                <div class="flex items-center space-x-4">
                    @auth('member')
                        <!-- Menu Admin (visible uniquement pour les admins) -->
                        @if(Auth::guard('member')->user()->isAdmin())
                            <div class="relative" x-data="{ adminOpen: false }">
                                <button @click="adminOpen = !adminOpen" class="flex items-center space-x-2 text-gray-700 hover:text-blue-600">
                                    <i class="fas fa-crown text-yellow-500 mr-1"></i>
                                    <span>Admin</span>
                                    <i class="fas fa-chevron-down text-sm"></i>
                                </button>
                                
                                <div x-show="adminOpen" @click.away="adminOpen = false" 
                                     class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg py-2 z-50">
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                                        <i class="fas fa-tachometer-alt w-5 mr-2"></i>Dashboard
                                    </a>
                                    <a href="{{ route('admin.digital-loans.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                                        <i class="fas fa-cloud w-5 mr-2"></i>Emprunts numériques
                                    </a>
                                    <a href="{{ route('admin.books.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                                        <i class="fas fa-book w-5 mr-2"></i>Livres
                                    </a>
                                    <a href="{{ route('admin.members.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                                        <i class="fas fa-users w-5 mr-2"></i>Membres
                                    </a>
                                    <a href="{{ route('admin.categories.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                                        <i class="fas fa-tags w-5 mr-2"></i>Catégories
                                    </a>
                                    <a href="{{ route('admin.loans.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                                        <i class="fas fa-hand-holding-heart w-5 mr-2"></i>Emprunts
                                    </a>
                                    <a href="{{ route('admin.loans.expired') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                                        <i class="fas fa-exclamation-triangle w-5 mr-2"></i>Retards
                                    </a>
                                    <hr class="my-2">
                                </div>
                            </div>
                        @endif

                        <!-- Menu utilisateur -->
                        <div class="relative" x-data="{ userOpen: false }">
                            <button @click="userOpen = !userOpen" class="flex items-center space-x-2 text-gray-700 hover:text-blue-600">
                                <span>{{ Auth::guard('member')->user()->name }}</span>
                                <i class="fas fa-chevron-down text-sm"></i>
                            </button>
                            
                            <div x-show="userOpen" @click.away="userOpen = false" 
                                 class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50">
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                                </a>
                                <a href="{{ route('profile') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                                    <i class="fas fa-user mr-2"></i>Profil
                                </a>
                                <a href="{{ route('member.loans') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                                    <i class="fas fa-book-open mr-2"></i>Mes emprunts
                                </a>
                                <a href="{{ route('member.digital-loans') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                                    <i class="fas fa-cloud mr-2"></i>Livres numériques
                                </a>
                                <hr class="my-2">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <!-- Menu pour visiteurs non connectés -->
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600">
                            <i class="fas fa-sign-in-alt mr-1"></i>Connexion
                        </a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                            Inscription
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Messages flash -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded">
                <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
            </div>
        </div>
    @endif

    <!-- Contenu principal -->
    <main class="py-8">
        @yield('content')
    </main>

   <!-- Footer amélioré -->
<footer class="bg-gradient-to-b from-gray-900 to-gray-800 text-white mt-auto">
    <!-- Vague décorative (optionnel) -->
    <div class="relative h-16 overflow-hidden">
        <div class="absolute bottom-0 w-full">
            <svg viewBox="0 0 1440 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-16 text-gray-50">
                <path d="M0,0 C480,50 960,50 1440,0 L1440,100 L0,100 Z" fill="currentColor" fill-opacity="0.1"/>
            </svg>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 lg:gap-12">
            <!-- Colonne 1 : Logo et description -->
            <div class="col-span-1">
                <h3 class="text-2xl font-bold text-white mb-4 flex items-center">
                    <div class="bg-blue-500 p-2 rounded-lg mr-3">
                        <i class="fas fa-book text-white"></i>
                    </div>
                    <span class="bg-gradient-to-r from-blue-400 to-blue-200 bg-clip-text text-transparent">BiblioTech</span>
                </h3>
                <p class="text-gray-300 text-sm leading-relaxed">
                    Bibliothèque universitaire en ligne. Accédez à des milliers de livres 
                    physiques et numériques depuis votre espace personnel.
                </p>
                
                <!-- Newsletter -->
                <div class="mt-6">
                    <h5 class="text-sm font-semibold text-gray-300 mb-2">Newsletter</h5>
                    <div class="flex">
                        <input type="email" placeholder="Votre email" 
                               class="flex-1 px-4 py-2 bg-gray-700 text-white rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        <button class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-r-lg transition">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>

                <!-- Réseaux sociaux avec effets -->
<div class="mt-6 flex space-x-4">
    <!-- WhatsApp (numéro principal) -->
    <a href="https://wa.me/22606722592" target="_blank" class="bg-gray-700 hover:bg-green-600 w-10 h-10 rounded-full flex items-center justify-center transition transform hover:scale-110" title="WhatsApp">
        <i class="fab fa-whatsapp text-white text-lg"></i>
    </a>
    
    <!-- Instagram (connecté avec Google) -->
    <a href="https://www.instagram.com/votre_compte_instagram" target="_blank" class="bg-gray-700 hover:bg-pink-600 w-10 h-10 rounded-full flex items-center justify-center transition transform hover:scale-110" title="Instagram">
        <i class="fab fa-instagram text-white text-lg"></i>
    </a>
    
    <!-- Twitter/X (avec votre numéro) -->
    <a href="https://twitter.com/06722592" target="_blank" class="bg-gray-700 hover:bg-blue-400 w-10 h-10 rounded-full flex items-center justify-center transition transform hover:scale-110" title="Twitter / X">
        <i class="fab fa-twitter text-white text-lg"></i>
    </a>
    
    <!-- Google (votre compte) -->
    <a href="mailto:kafandojoel968@gmail.com" class="bg-gray-700 hover:bg-red-600 w-10 h-10 rounded-full flex items-center justify-center transition transform hover:scale-110" title="Google / Email">
        <i class="fab fa-google text-white text-lg"></i>
    </a>
</div>
            </div>

            <!-- Colonne 2 : Navigation -->
            <div>
                <h4 class="text-lg font-semibold text-white mb-4 relative">
                    Navigation
                    <span class="absolute bottom-0 left-0 w-12 h-0.5 bg-blue-500"></span>
                </h4>
                <ul class="space-y-3">
                    <li>
                        <a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition flex items-center group">
                            <i class="fas fa-chevron-right text-xs mr-2 text-blue-400 group-hover:translate-x-1 transition"></i>
                            Accueil
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('catalogue.index') }}" class="text-gray-300 hover:text-white transition flex items-center group">
                            <i class="fas fa-chevron-right text-xs mr-2 text-blue-400 group-hover:translate-x-1 transition"></i>
                            Catalogue
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('library.info') }}" class="text-gray-300 hover:text-white transition flex items-center group">
                            <i class="fas fa-chevron-right text-xs mr-2 text-blue-400 group-hover:translate-x-1 transition"></i>
                            Bibliothèque
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('categories.index') }}" class="text-gray-300 hover:text-white transition flex items-center group">
                            <i class="fas fa-chevron-right text-xs mr-2 text-blue-400 group-hover:translate-x-1 transition"></i>
                            Catégories
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Colonne 3 : Ressources -->
            <div>
                <h4 class="text-lg font-semibold text-white mb-4 relative">
                    Ressources
                    <span class="absolute bottom-0 left-0 w-12 h-0.5 bg-blue-500"></span>
                </h4>
                <ul class="space-y-3">
                    <li>
                        <a href="{{ route('catalogue.index') }}?type=digital" class="text-gray-300 hover:text-white transition flex items-center group">
                            <i class="fas fa-cloud mr-2 text-blue-400"></i>
                            <span>Livres numériques</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('catalogue.index') }}" class="text-gray-300 hover:text-white transition flex items-center group">
                            <i class="fas fa-star mr-2 text-yellow-400"></i>
                            <span>Nouveautés</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Colonne 4 : Aide et contact -->
            <div>
                <h4 class="text-lg font-semibold text-white mb-4 relative">
                    Aide & Contact
                    <span class="absolute bottom-0 left-0 w-12 h-0.5 bg-blue-500"></span>
                </h4>
                <ul class="space-y-3">
                    <li>
                        <a href="#" class="text-gray-300 hover:text-white transition flex items-center group">
                            <i class="fas fa-question-circle mr-2 text-blue-400"></i>
                            <span>FAQ</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-300 hover:text-white transition flex items-center group">
                            <i class="fas fa-envelope mr-2 text-blue-400"></i>
                            <span>Contact</span>
                        </a>
                    </li>
                    <!-- Contacts téléphoniques -->
<li class="flex items-start space-x-3">
    <i class="fas fa-phone-alt text-blue-400 mt-1"></i>
    <div class="space-y-2">
        <!-- Premier numéro -->
        <div>
            <a href="tel:+22606722592" class="text-gray-300 hover:text-white text-sm transition flex items-center">
                <span class="bg-blue-900 bg-opacity-30 px-2 py-0.5 rounded mr-2 text-xs text-blue-300">Principal</span>
                +226 06 72 25 92
            </a>
        </div>
        <!-- Deuxième numéro -->
        <div>
            <a href="tel:+22666202816" class="text-gray-300 hover:text-white text-sm transition flex items-center">
                <span class="bg-gray-700 px-2 py-0.5 rounded mr-2 text-xs text-gray-300">Secondaire</span>
                +226 66 20 28 16
            </a>
        </div>
    </div>
</li>

<!-- Email -->
<li class="flex items-start space-x-3">
    <i class="fas fa-envelope text-blue-400 mt-1"></i>
    <div>
        <a href="mailto:kafandojoel968@gmail.com" class="text-gray-300 hover:text-white text-sm transition">
            kafandojoel968@gmail.com
        </a>
        <p class="text-gray-400 text-xs mt-1">Réponse sous 24h</p>
    </div>
</li>
                </ul>
            </div>
        </div>

        <!-- Mentions légales et copyright -->
        <div class="border-t border-gray-700 mt-12 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm text-center md:text-left">
                    © {{ date('Y') }} Bibliothèque Universitaire. Tous droits réservés.
                </p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="text-gray-400 hover:text-white text-sm transition">Mentions légales</a>
                    <a href="#" class="text-gray-400 hover:text-white text-sm transition">CGU</a>
                    <a href="#" class="text-gray-400 hover:text-white text-sm transition">Politique de confidentialité</a>
                    <a href="#" class="text-gray-400 hover:text-white text-sm transition">Cookies</a>
                </div>
            </div>
        </div>
    </div>
</footer>

    <!-- Alpine.js pour les menus déroulants -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    @stack('scripts')
</body>
</html>