<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProviderController extends Controller
{
    public function index()
    {
        $providers = Provider::withCount('books')->latest()->paginate(10);
        return view('admin.providers.index', compact('providers'));
    }

    public function create()
    {
        return view('admin.providers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                 => 'required|string|max:255',
            'base_url'             => 'required|url',
            'api_key'              => 'required|string',
            'status'               => 'required|in:active,inactive',
            'sync_frequency_hours' => 'required|integer|min:1',
        ]);

        $provider = new Provider();
        $provider->name                 = $validated['name'];
        $provider->base_url             = $validated['base_url'];
        $provider->status               = $validated['status'];
        $provider->sync_frequency_hours = $validated['sync_frequency_hours'];
        $provider->api_key              = $validated['api_key']; // déclenche le mutateur
        $provider->save();

        return redirect()->route('admin.providers.index')
            ->with('success', 'Fournisseur créé avec succès.');
    }

    public function edit(Provider $provider)
    {
        return view('admin.providers.edit', compact('provider'));
    }

    public function update(Request $request, Provider $provider)
    {
        $validated = $request->validate([
            'name'                 => 'required|string|max:255',
            'base_url'             => 'required|url',
            'status'               => 'required|in:active,inactive',
            'sync_frequency_hours' => 'required|integer|min:1',
        ]);

        $provider->name                 = $validated['name'];
        $provider->base_url             = $validated['base_url'];
        $provider->status               = $validated['status'];
        $provider->sync_frequency_hours = $validated['sync_frequency_hours'];

        if ($request->filled('api_key')) {
            $provider->api_key = $request->api_key;
        }

        $provider->save();

        return redirect()->route('admin.providers.index')
            ->with('success', 'Fournisseur mis à jour.');
    }

    public function destroy(Provider $provider)
    {
        $provider->delete();
        return back()->with('success', 'Fournisseur supprimé.');
    }

    public function toggleStatus(Provider $provider)
    {
        $provider->update([
            'status' => $provider->status === 'active' ? 'inactive' : 'active',
        ]);

        return back()->with('success', 'Statut mis à jour.');
    }

    public function testConnection(Provider $provider)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $provider->api_key,
                'Accept'        => 'application/json',
            ])->timeout(10)->get($provider->base_url . '/ping');

            if ($response->successful()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Connexion réussie — HTTP ' . $response->status(),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Erreur HTTP ' . $response->status(),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur : ' . $e->getMessage(),
            ]);
        }
    }
}