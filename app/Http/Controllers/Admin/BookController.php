<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * Liste des livres (admin)
     */
    public function index(Request $request): View
    {
        $query = Book::with('category')->withCount('loans');
        
        // Filtre de recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }
        
        // Filtre par type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filtre par disponibilité
        if ($request->filled('availability')) {
            if ($request->availability === 'available') {
                $query->where('available_copies', '>', 0);
            } elseif ($request->availability === 'unavailable') {
                $query->where('available_copies', 0);
            }
        }
        
        // Tri
        $allowedSorts = ['title', 'author', 'created_at', 'loans_count'];
        $sort = in_array($request->get('sort'), $allowedSorts) ? $request->get('sort') : 'created_at';
        $direction = $request->get('direction') === 'desc' ? 'desc' : 'asc';
        
        if ($sort === 'loans_count') {
            $query->orderBy('loans_count', $direction);
        } else {
            $query->orderBy($sort, $direction);
        }
        
        $books = $query->paginate(15)->withQueryString();
        
        return view('admin.books.index', compact('books'));
    }

    /**
     * Formulaire de création
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.books.create', compact('categories'));
    }

    /**
     * Enregistrer un nouveau livre
     */
    public function store(Request $request): RedirectResponse
    {
        $rules = [
    'title'          => 'required|string|max:255',
    'author'         => 'required|string|max:150',
    'isbn'           => 'required|string|max:20|unique:books',
    'category_id'    => 'required|exists:categories,id',  // ← DEVENU OBLIGATOIRE
    'description'    => 'nullable|string',
    'published_year' => 'required|integer|min:1000|max:' . date('Y'), // ← DEVENU OBLIGATOIRE
    'publisher'      => 'required|string|max:150',        // ← DEVENU OBLIGATOIRE
    'type'           => 'required|in:physical,digital',
    'total_copies'   => 'required|integer|min:1',
    'cover_image'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    'max_simultaneous_loans' => 'nullable|integer|min:1|max:10',
    'licence_expiration_date' => 'nullable|date|after:today',
];

        // Règles conditionnelles pour les livres numériques
        if ($request->type === 'digital') {
            $rules['source_type'] = 'required|in:upload,url';
            
            if ($request->source_type === 'upload') {
                $rules['file'] = 'required|file|mimes:pdf,epub|max:51200'; // 50MB max
            } else {
                $rules['external_url'] = 'required|url|active_url';
            }
        }

$validated = $request->validate($rules, [
    'category_id.required' => 'La catégorie est obligatoire.',
    'published_year.required' => 'L\'année de publication est obligatoire.',
    'publisher.required' => 'L\'éditeur est obligatoire.',
]);
        // Gestion de l'image de couverture
        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('covers', 'public');
        }

        $validated['available_copies'] = $validated['total_copies'];

        // Gestion des livres numériques
        if ($request->type === 'digital') {
            $validated['max_simultaneous_loans'] = $request->max_simultaneous_loans ?? 3;
            $validated['licence_expiration_date'] = $request->licence_expiration_date;
            
            if ($request->source_type === 'upload') {
                $validated['encrypted_file_path'] = $request->file('file')
                    ->store('digital-books', 'protected');
                $validated['is_external'] = false;
                $validated['external_url'] = null;
            } else {
                $validated['external_url'] = $request->external_url;
                $validated['is_external'] = true;
                $validated['encrypted_file_path'] = null;
            }
        }

        Book::create($validated);

        return redirect()->route('admin.books.index')
            ->with('success', 'Livre créé avec succès.');
    }

    /**
     * Afficher les détails d'un livre
     */
    public function show(Book $book): View
    {
        $book->load([
            'category', 
            'provider',
            'loans' => function($q) {
                $q->with('member')->latest()->limit(10);
            },
            'digitalLoans' => function($q) {
                $q->with('member')->latest()->limit(5);
            }
        ]);
        
        $totalLoans = $book->loans()->count();
        $activeLoans = $book->activeLoans()->count();
        $totalReservations = $book->reservations()->count();
        
        return view('admin.books.show', compact('book', 'totalLoans', 'activeLoans', 'totalReservations'));
    }

    /**
     * Formulaire d'édition
     */
    public function edit(Book $book): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.books.edit', compact('book', 'categories'));
    }

    /**
     * Mettre à jour un livre
     */
    public function update(Request $request, Book $book): RedirectResponse
    {
        $rules = [
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:150',
            'isbn'           => 'required|string|max:20|unique:books,isbn,' . $book->id,
            'category_id'    => 'nullable|exists:categories,id',
            'description'    => 'nullable|string',
            'published_year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'publisher'      => 'nullable|string|max:150',
            'type'           => 'required|in:physical,digital',
            'total_copies'   => 'required|integer|min:1',
            'cover_image'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'max_simultaneous_loans' => 'nullable|integer|min:1|max:10',
            'licence_expiration_date' => 'nullable|date|after:today',
        ];

        // Règles conditionnelles pour les livres numériques
        if ($request->type === 'digital') {
            $rules['source_type'] = 'required|in:upload,url';
            
            if ($request->source_type === 'upload') {
                $rules['file'] = 'nullable|file|mimes:pdf,epub|max:51200'; // 50MB max, nullable pour conserver l'ancien
            } else {
                $rules['external_url'] = 'required|url|active_url';
            }
        }

        $validated = $request->validate($rules);

        // Gestion de l'image de couverture
        if ($request->hasFile('cover_image')) {
            // Supprimer l'ancienne image
            if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')
                ->store('covers', 'public');
        }

        // Ajuster les copies disponibles
        $diff = $validated['total_copies'] - $book->total_copies;
        $validated['available_copies'] = max(0, $book->available_copies + $diff);

        // Gestion des livres numériques
        if ($request->type === 'digital') {
            $validated['max_simultaneous_loans'] = $request->max_simultaneous_loans ?? 3;
            $validated['licence_expiration_date'] = $request->licence_expiration_date;
            
            if ($request->source_type === 'upload') {
                if ($request->hasFile('file')) {
                    // Supprimer l'ancien fichier si existant
                    if ($book->encrypted_file_path && Storage::disk('protected')->exists($book->encrypted_file_path)) {
                        Storage::disk('protected')->delete($book->encrypted_file_path);
                    }
                    $validated['encrypted_file_path'] = $request->file('file')
                        ->store('digital-books', 'protected');
                } else {
                    // Conserver l'ancien fichier
                    $validated['encrypted_file_path'] = $book->encrypted_file_path;
                }
                $validated['is_external'] = false;
                $validated['external_url'] = null;
            } else {
                $validated['external_url'] = $request->external_url;
                $validated['is_external'] = true;
                // Supprimer l'ancien fichier uploadé si on passe en URL
                if ($book->encrypted_file_path && Storage::disk('protected')->exists($book->encrypted_file_path)) {
                    Storage::disk('protected')->delete($book->encrypted_file_path);
                }
                $validated['encrypted_file_path'] = null;
            }
        } else {
            // Si on passe de numérique à physique, nettoyer les données numériques
            if ($book->isDigital()) {
                if ($book->encrypted_file_path && Storage::disk('protected')->exists($book->encrypted_file_path)) {
                    Storage::disk('protected')->delete($book->encrypted_file_path);
                }
                $validated['encrypted_file_path'] = null;
                $validated['external_url'] = null;
                $validated['is_external'] = false;
                $validated['max_simultaneous_loans'] = null;
                $validated['licence_expiration_date'] = null;
            }
        }

        $book->update($validated);

        return redirect()->route('admin.books.show', $book)
            ->with('success', 'Livre mis à jour avec succès.');
    }

    /**
     * Supprimer un livre
     */
    public function destroy(Book $book): RedirectResponse
    {
        // Vérifier s'il y a des emprunts en cours
        if ($book->activeLoans()->exists()) {
            return back()->with('error', 'Impossible de supprimer un livre avec des emprunts en cours.');
        }

        // Supprimer les fichiers associés
        if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
            Storage::disk('public')->delete($book->cover_image);
        }
        
        if ($book->encrypted_file_path && Storage::disk('protected')->exists($book->encrypted_file_path)) {
            Storage::disk('protected')->delete($book->encrypted_file_path);
        }

        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', 'Livre supprimé avec succès.');
    }

    /**
     * Supprimer le fichier PDF d'un livre numérique
     */
    public function deleteFile(Book $book): RedirectResponse
    {
        if (!$book->isDigital()) {
            return back()->with('error', 'Ce livre n\'est pas de type numérique.');
        }

        if ($book->encrypted_file_path && Storage::disk('protected')->exists($book->encrypted_file_path)) {
            Storage::disk('protected')->delete($book->encrypted_file_path);
            $book->update([
                'encrypted_file_path' => null, 
                'file_size' => null, 
                'file_type' => null
            ]);
            
            return back()->with('success', 'Fichier PDF supprimé avec succès.');
        }
        
        return back()->with('error', 'Aucun fichier associé à ce livre.');
    }

    /**
     * API: Statistiques d'un livre (pour dashboard)
     */
    public function statistics(Book $book)
    {
        return response()->json([
            'total_loans' => $book->loans()->count(),
            'active_loans' => $book->activeLoans()->count(),
            'total_reservations' => $book->reservations()->count(),
            'pending_reservations' => $book->reservations()->where('status', 'pending')->count(),
            'available_copies' => $book->available_copies,
            'total_copies' => $book->total_copies,
        ]);
    }

    /**
     * Dupliquer un livre (pratique pour les séries)
     */
    public function duplicate(Book $book): RedirectResponse
    {
        $newBook = $book->replicate();
        $newBook->isbn = $book->isbn . '-copy';
        $newBook->title = $book->title . ' (copie)';
        $newBook->created_at = now();
        $newBook->updated_at = now();
        $newBook->save();

        return redirect()->route('admin.books.edit', $newBook)
            ->with('success', 'Livre dupliqué avec succès. Modifiez les informations nécessaires.');
    }

    /**
     * Export de la liste des livres (CSV)
     */
    public function export()
    {
        $books = Book::with('category')->get();
        
        $filename = 'livres-' . date('Y-m-d') . '.csv';
        $handle = fopen('php://temp', 'w+');
        
        // En-têtes CSV
        fputcsv($handle, [
            'ID', 'Titre', 'Auteur', 'ISBN', 'Catégorie', 
            'Type', 'Source', 'Total copies', 'Disponibles', 'Emprunts'
        ]);
        
        foreach ($books as $book) {
            fputcsv($handle, [
                $book->id,
                $book->title,
                $book->author,
                $book->isbn,
                $book->category?->name ?? 'N/A',
                $book->type === 'digital' ? 'Numérique' : 'Physique',
                $book->is_external ? 'URL externe' : 'Fichier uploadé',
                $book->total_copies,
                $book->available_copies,
                $book->loans()->count(),
            ]);
        }
        
        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);
        
        return response($content)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}