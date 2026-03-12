<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class ProviderController extends Controller
{
    /**
     * Afficher la liste des fournisseurs
     */
    public function index(): View
    {
        $providers = Provider::withCount('books')->latest()->paginate(10);
        
        return view('admin.providers.index', compact('providers'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create(): View
    {
        return view('admin.providers.create');
    }

    /**
     * Enregistrer un nouveau fournisseur
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:providers',
            'base_url' => 'required|url',
            'api_key' => 'required|string',
            'status' => 'required|in:active,inactive',
            'sync_frequency_hours' => 'required|integer|min:1|max:168',
        ]);

        // Le mutateur setApiKeyAttribute va chiffrer automatiquement
        Provider::create($validated);

        return redirect()->route('admin.providers.index')
            ->with('success', 'Fournisseur ajouté avec succès.');
    }

    /**
     * Afficher les détails d'un fournisseur
     */
    public function show(Provider $provider): View
    {
        $provider->load('books');
        $books = $provider->books()->latest()->paginate(15);
        
        return view('admin.providers.show', compact('provider', 'books'));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(Provider $provider): View
    {
        return view('admin.providers.edit', compact('provider'));
    }

    /**
     * Mettre à jour un fournisseur
     */
    public function update(Request $request, Provider $provider): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:providers,name,' . $provider->id,
            'base_url' => 'required|url',
            'api_key' => 'nullable|string', // Optionnel pour la mise à jour
            'status' => 'required|in:active,inactive',
            'sync_frequency_hours' => 'required|integer|min:1|max:168',
        ]);

        // Si une nouvelle clé API est fournie, elle sera chiffrée automatiquement
        if ($request->filled('api_key')) {
            $provider->api_key = $request->api_key; // Le mutateur s'occupe du chiffrement
        }

        $provider->update($validated);

        return redirect()->route('admin.providers.index')
            ->with('success', 'Fournisseur mis à jour avec succès.');
    }

    /**
     * Supprimer un fournisseur
     */
    public function destroy(Provider $provider): RedirectResponse
    {
        // Vérifier si des livres sont liés à ce fournisseur
        if ($provider->books()->exists()) {
            return back()->with('error', 
                'Impossible de supprimer un fournisseur qui a des livres associés.');
        }

        $provider->delete();

        return redirect()->route('admin.providers.index')
            ->with('success', 'Fournisseur supprimé avec succès.');
    }

    /**
     * Tester la connexion à l'API du fournisseur
     */
    public function testConnection(Provider $provider)
    {
        try {
            // Tentative de connexion à l'API (exemple générique)
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $provider->api_key,
                'Accept' => 'application/json',
            ])->get($provider->base_url . '/test');

            if ($response->successful()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Connexion réussie !'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur HTTP : ' . $response->status()
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de connexion : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Synchroniser manuellement un fournisseur
     */
    //public function sync(Provider $provider): RedirectResponse
    //{
      //  if (!$provider->isActive()) {
     //       return back()->with('error', 'Ce fournisseur n\'est pas actif.');
        //}

       // try {
            // Appeler la commande de synchronisation
            // \Artisan::call('books:sync', ['provider' => $provider->id]);
            
         //   return back()->with('success', 
              //  'Synchronisation lancée avec succès. Vérifiez les logs pour les détails.');
      //  } catch (\Exception $e) {
          //  return back()->with('error', 
              //  'Erreur lors de la synchronisation : ' . $e->getMessage());
       // }
    //}

    /**
 * Synchroniser manuellement un fournisseur
 */
public function sync(Provider $provider): RedirectResponse
{
    if (!$provider->isActive()) {
        return back()->with('error', 'Ce fournisseur n\'est pas actif.');
    }

    // Message temporaire en attendant l'implémentation
    return back()->with('info', 
        'La synchronisation automatique sera disponible dans une prochaine version.');
}
    /**
     * API : Obtenir les statistiques d'un fournisseur
     */
    public function statistics(Provider $provider)
    {
        $stats = [
            'total_books' => $provider->books()->count(),
            'digital_books' => $provider->books()->where('type', 'digital')->count(),
            'physical_books' => $provider->books()->where('type', 'physical')->count(),
            'last_sync' => $provider->last_sync_at ? $provider->last_sync_at->diffForHumans() : 'Jamais',
            'needs_sync' => $provider->needsSync(),
        ];

        return response()->json($stats);
    }
}