<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    /**
     * Afficher la liste des favoris (vue admin)
     */
    public function index(Request $request)
    {
        $query = Favorite::with(['member', 'book']);

        // Filtre par membre
        if ($request->filled('member_id')) {
            $query->where('member_id', $request->member_id);
        }

        // Filtre par livre
        if ($request->filled('book_id')) {
            $query->where('book_id', $request->book_id);
        }

        $favorites = $query->latest()->paginate(15);
        
        $members = Member::all();
        $books = Book::all();

        return view('favorites.index', compact('favorites', 'members', 'books'));
    }

    /**
     * Ajouter un livre aux favoris (AJAX/API)
     */
    public function store(Request $request): RedirectResponse
    {
        // Vérifier si l'utilisateur est connecté
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Vous devez être connecté pour ajouter des favoris.');
        }

        $validated = $request->validate([
            'book_id' => 'required|exists:books,id'
        ]);

        $user = Auth::user();
        
        // Trouver le member correspondant
        if ($user instanceof Member) {
            $member = $user;
        } else {
            $member = Member::where('email', $user->email)->first();
            
            if (!$member) {
                return back()->with('error', 'Profil membre non trouvé.');
            }
        }

        // Vérifier si déjà en favori
        $exists = Favorite::where('member_id', $member->id)
            ->where('book_id', $validated['book_id'])
            ->exists();

        if ($exists) {
            return back()->with('info', 'Ce livre est déjà dans vos favoris.');
        }

        // Ajouter aux favoris
        Favorite::create([
            'member_id' => $member->id,
            'book_id' => $validated['book_id']
        ]);

        return back()->with('success', 'Livre ajouté aux favoris.');
    }

    /**
     * Afficher les détails d'un favori
     */
    public function show(Favorite $favorite)
    {
        $favorite->load(['member', 'book']);
        
        return view('favorites.show', compact('favorite'));
    }

    /**
     * Supprimer un favori
     */
    public function destroy(Favorite $favorite): RedirectResponse
    {
        $favorite->delete();

        return back()->with('success', 'Retiré des favoris avec succès.');
    }

    /**
     * Mes favoris (pour membre connecté)
     */
    public function myFavorites()
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Veuillez vous connecter pour voir vos favoris.');
        }

        // Trouver le member correspondant
        if ($user instanceof Member) {
            $member = $user;
        } else {
            $member = Member::where('email', $user->email)->first();
        }

        if (!$member) {
            return redirect()->route('home')
                ->with('error', 'Profil membre non trouvé.');
        }

        $favorites = Favorite::where('member_id', $member->id)
            ->with('book.category')
            ->latest()
            ->paginate(12);

        return view('favorites.my-favorites', compact('favorites'));
    }

    /**
     * Ajouter/retirer des favoris (toggle) - pour AJAX
     */
    public function toggle(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Non authentifié'], 401);
        }

        $validated = $request->validate([
            'book_id' => 'required|exists:books,id'
        ]);

        $user = Auth::user();
        
        // Trouver le member correspondant
        if ($user instanceof Member) {
            $member = $user;
        } else {
            $member = Member::where('email', $user->email)->first();
            
            if (!$member) {
                return response()->json(['error' => 'Membre non trouvé'], 404);
            }
        }

        $favorite = Favorite::where('member_id', $member->id)
            ->where('book_id', $validated['book_id'])
            ->first();

        if ($favorite) {
            // Retirer des favoris
            $favorite->delete();
            $status = 'removed';
            $message = 'Livre retiré des favoris';
        } else {
            // Ajouter aux favoris
            Favorite::create([
                'member_id' => $member->id,
                'book_id' => $validated['book_id']
            ]);
            $status = 'added';
            $message = 'Livre ajouté aux favoris';
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'count' => Favorite::where('member_id', $member->id)->count()
        ]);
    }

    /**
     * Compter les favoris d'un livre
     */
    public function count(Book $book)
    {
        $count = Favorite::where('book_id', $book->id)->count();
        
        return response()->json(['count' => $count]);
    }

    /**
     * Vérifier si un livre est en favori pour l'utilisateur connecté
     */
    public function check(Book $book)
    {
        if (!Auth::check()) {
            return response()->json(['favorite' => false]);
        }

        $user = Auth::user();
        
        if ($user instanceof Member) {
            $member = $user;
        } else {
            $member = Member::where('email', $user->email)->first();
        }

        if (!$member) {
            return response()->json(['favorite' => false]);
        }

        $isFavorite = Favorite::where('member_id', $member->id)
            ->where('book_id', $book->id)
            ->exists();

        return response()->json(['favorite' => $isFavorite]);
    }

    /**
     * Favoris populaires (top livres les plus favorisés)
     */
    public function popular()
    {
        $popularBooks = Book::withCount('favoritedBy')
            ->orderBy('favorited_by_count', 'desc')
            ->limit(10)
            ->get();

        return response()->json($popularBooks);
    }

    /**
     * Exporter les favoris d'un membre (PDF/CSV) - à implémenter
     */
    public function export()
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        // Logique d'export à implémenter
        return back()->with('info', 'Fonctionnalité d\'export à venir.');
    }
}