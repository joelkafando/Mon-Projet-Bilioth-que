<?php
// app/Http/Controllers/HomeController.php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Category;
use App\Models\Reservation;
use App\Models\Favorite;
use App\Models\DigitalLoan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Page d'accueil publique
     */
    public function index(): View
    {
        // Récupérer les derniers livres ajoutés
        $newBooks = Book::latest()->take(6)->get();
        
        // Récupérer les livres les plus populaires
        $popularBooks = Book::withCount('loans')
       ->having('loans_count', '>', 0)  // ✅ FILTRE : seulement les livres avec au moins 1 emprunt
       ->orderBy('loans_count', 'desc')
       ->limit(6)
       ->get();
        
        $totalBooks = Book::count();
        $totalMembers = Member::where('status', 'active')->count();
        $availableBooks = Book::where('available_copies', '>', 0)->count();

        return view('home', compact(
            'newBooks', 
            'popularBooks', 
            'totalBooks', 
            'totalMembers', 
            'availableBooks'
        ));
    }

    /**
     * Dashboard membre
     */
   public function dashboard(): View
{
    /** @var \App\Models\Member $member */
    $member = Auth::guard('member')->user();

    // Maintenant l'IDE sait que $member est un objet Member
    // et reconnaît toutes ses méthodes

    // Emprunts actifs (en cours ou en retard)
    $activeLoans = $member->activeLoans()      // ✅ Plus d'erreur
        ->with('book')
        ->get();

    // Réservations en attente
    $pendingReservations = $member->activeReservations()  // ✅ Plus d'erreur
        ->with('book')
        ->get();

    // Favoris
    $favorites = $member->favorites()          // ✅ Plus d'erreur
        ->with('book')
        ->latest()
        ->take(5)
        ->get();

    // Emprunts numériques actifs
    $activeDigitalLoans = $member->activeDigitalLoans()->count();  // ✅ Plus d'erreur

    return view('member.dashboard', compact(
        'member',
        'activeLoans',
        'pendingReservations',
        'favorites',
        'activeDigitalLoans'
    ));
}
    /**
     * Dashboard admin
     */
    public function adminDashboard(): View
    {
        $totalMembers = Member::count();
        $totalBooks = Book::count();
        $totalDigitalBooks = Book::where('type', 'digital')->count();
        $totalPhysicalBooks = Book::where('type', 'physical')->count();
        
        $activeLoans = Loan::whereNull('returned_at')->count();
        $overdueLoans = Loan::where('due_date', '<', now())
            ->whereNull('returned_at')
            ->count();
        $loansToday = Loan::whereDate('borrowed_at', today())->count();
        
        $recentLoans = Loan::with(['member', 'book'])
            ->latest()
            ->take(10)
            ->get();
        
        $recentMembers = Member::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalMembers',
            'totalBooks',
            'totalDigitalBooks',
            'totalPhysicalBooks',
            'activeLoans',
            'overdueLoans',
            'loansToday',
            'recentLoans',
            'recentMembers'
        ));
    }

    /**
     * Page de statistiques (admin)
     */
    public function statistics(): View
    {
        // Statistiques mensuelles des emprunts
        $loansByMonth = Loan::selectRaw('MONTH(borrowed_at) as month, COUNT(*) as total')
            ->whereYear('borrowed_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        // Catégories les plus populaires
        $popularCategories = Category::withCount('books')
            ->orderBy('books_count', 'desc')
            ->take(5)
            ->get();
        
        // Membres les plus actifs
        $topMembers = Member::withCount('loans')
            ->orderBy('loans_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.statistics', compact(
            'loansByMonth',
            'popularCategories',
            'topMembers'
        ));
    }
}