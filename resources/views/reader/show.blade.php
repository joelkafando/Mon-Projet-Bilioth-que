{{-- resources/views/reader/show.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $book->title }} - Lecteur sécurisé</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Empêcher la sélection et le clic droit */
        body {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
        
        #pdf-viewer {
            width: 100%;
            height: calc(100vh - 180px);
            border: none;
            background-color: #f3f4f6;
            pointer-events: auto;
        }
        
        /* Désactiver le zoom par défaut */
        .no-zoom {
            touch-action: pan-y pinch-zoom;
        }
    </style>
</head>
<body class="bg-gray-100 no-zoom" oncontextmenu="return false;">
    <!-- Barre d'outils -->
    <div class="bg-gray-800 text-white p-4 flex justify-between items-center">
        <div class="flex items-center space-x-4">
            <a href="{{ route('catalogue.show', $book) }}" class="text-gray-300 hover:text-white">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
            <div>
                <h1 class="text-xl font-semibold">{{ $book->title }}</h1>
                <p class="text-sm text-gray-400">{{ $book->author }}</p>
            </div>
        </div>
        
        <div class="flex items-center space-x-4">
            <div class="text-sm bg-green-700 px-3 py-1 rounded">
                <i class="far fa-clock mr-1"></i>Expire le {{ $digitalLoan->expires_at->format('d/m/Y H:i') }}
            </div>
            
            <button id="fullscreenBtn" class="text-gray-300 hover:text-white">
                <i class="fas fa-expand"></i>
            </button>
        </div>
    </div>
    
    <!-- Lecteur PDF -->
    <div class="p-4">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <iframe id="pdf-viewer" 
                    src="{{ $pdfUrl }}"
                    allowfullscreen
                    webkitallowfullscreen>
            </iframe>
        </div>
    </div>
    
    <!-- Message de protection (invisible) -->
    <div id="protectionMessage" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden" style="z-index: 9999;">
        <div class="bg-white p-6 rounded-lg max-w-md">
            <p class="text-red-600 font-semibold mb-4">⛔ Action interdite</p>
            <p class="text-gray-700">Le téléchargement direct n'est pas autorisé sur cette plateforme.</p>
        </div>
    </div>
    
    <script>
        // Empêcher le clic droit
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            showProtectionMessage();
            return false;
        });
        
        // Empêcher les raccourcis clavier de téléchargement
        document.addEventListener('keydown', function(e) {
            // Ctrl+S, Ctrl+P, Ctrl+Shift+S, etc.
            if (e.ctrlKey && (e.key === 's' || e.key === 'p' || e.key === 'u')) {
                e.preventDefault();
                showProtectionMessage();
                return false;
            }
            
            // F12 (Outils de développement)
            if (e.key === 'F12') {
                e.preventDefault();
                showProtectionMessage();
                return false;
            }
        });
        
        // Plein écran
        document.getElementById('fullscreenBtn').addEventListener('click', function() {
            const iframe = document.getElementById('pdf-viewer');
            if (iframe.requestFullscreen) {
                iframe.requestFullscreen();
            }
        });
        
        // Afficher un message de protection
        function showProtectionMessage() {
            const msg = document.getElementById('protectionMessage');
            msg.classList.remove('hidden');
            setTimeout(() => {
                msg.classList.add('hidden');
            }, 2000);
        }
        
        // Bloquer le drag & drop
        document.addEventListener('dragstart', function(e) {
            e.preventDefault();
        });
    </script>
</body>
</html>