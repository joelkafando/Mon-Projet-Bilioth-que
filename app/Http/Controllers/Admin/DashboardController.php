<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Member;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\DigitalLoan;
use App\Models\Provider;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            // Livres
            'total_books'            => Book::count(),
            'physical_books'         => Book::where('type', 'physical')->count(),
            'digital_books'          => Book::where('type', 'digital')->count(),
            
            // Membres
            'total_members'          => Member::count(),
            'active_members'         => Member::where('status', 'active')->count(),
            'suspended_members'      => Member::where('status', 'suspended')->count(),
            
            // Emprunts
            'active_loans'           => Loan::whereIn('status', ['ongoing', 'overdue'])->count(),
            'overdue_loans'          => Loan::where('status', 'overdue')->count(),
            'returned_loans_today'   => Loan::whereDate('returned_at', today())->count(),
            
            // Réservations
            'pending_reservations'   => Reservation::whereIn('status', ['pending', 'notified'])->count(),
            
            // Numérique
            'active_digital_loans'   => DigitalLoan::where('is_active', true)
                                            ->where('expires_at', '>', now())->count(),
            
            // Providers
            'total_providers'        => Provider::count(),
            'active_providers'       => Provider::where('status', 'active')->count(),
        ];

        // Derniers emprunts
        $recentLoans = Loan::with(['member', 'book'])
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        // Emprunts en retard
        $overdueLoans = Loan::with(['member', 'book'])
            ->where('status', 'overdue')
            ->orderBy('due_date')
            ->take(5)
            ->get();

        // Livres les plus populaires
        $popularBooks = Book::withCount('loans')
            ->orderBy('loans_count', 'desc')
            ->take(5)
            ->get();

        // Membres avec retards
        $problematicMembers = Member::where('late_count', '>', 0)
            ->orderByDesc('late_count')
            ->take(5)
            ->get();

        // Derniers membres inscrits
        $recentMembers = Member::latest()->take(5)->get();

        // Derniers livres ajoutés
        $recentBooks = Book::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'stats', 
            'recentLoans', 
            'overdueLoans',
            'popularBooks', 
            'problematicMembers',
            'recentMembers',
            'recentBooks'
        ));
    }
}