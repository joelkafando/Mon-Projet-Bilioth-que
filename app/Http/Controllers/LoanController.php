<?php
namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\View\View;

class LoanController extends Controller
{
    // ─── Helper universel guard ───────────────────────────────────
    private function getAuthMember(): ?Member
    {
        $user = Auth::guard('member')->user() ?? Auth::user();
        if (!$user) return null;
        if ($user instanceof Member) return $user;
        return Member::where('email', $user->email)->first();
    }

    /**
     * Mise à jour automatique des emprunts en retard
     */
    private function updateOverdueLoans(): void
    {
        Loan::whereIn('status', ['ongoing', 'active'])
            ->where('due_date', '<', Carbon::today())
            ->whereNull('returned_at')
            ->update(['status' => 'overdue']);
    }

    /**
     * Liste des emprunts (admin)
     */
    public function index(Request $request)
    {
        // Mise à jour automatique des emprunts en retard
        $this->updateOverdueLoans();

        $query = Loan::with(['member', 'book']);

        // Filtres
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->whereNull('returned_at')->whereIn('status', ['ongoing', 'active']);
            } elseif ($request->status === 'returned') {
                $query->whereNotNull('returned_at');
            } elseif ($request->status === 'overdue') {
                $query->where('status', 'overdue');
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('member_id')) {
            $query->where('member_id', $request->member_id);
        }

        if ($request->filled('book_id')) {
            $query->where('book_id', $request->book_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('borrowed_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('borrowed_at', '<=', $request->date_to);
        }

        if ($request->boolean('overdue_only')) {
            $query->where('status', 'overdue');
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->whereHas('book', fn($b) => $b->where('title', 'like', "%$s%"))
                  ->orWhereHas('member', fn($m) => $m->where('name', 'like', "%$s%"));
            });
        }

        $loans   = $query->latest()->paginate(15)->withQueryString();
        $members = Member::orderBy('name')->get();
        $books   = Book::orderBy('title')->get();

        return view('loans.index', compact('loans', 'members', 'books'));
    }

    /**
     * Formulaire de création d'emprunt
     */
    public function create(Request $request)
    {
        $members = Member::where('status', 'active')->orderBy('name')->get();
        $books   = Book::where('type', 'physical')
                       ->where('available_copies', '>', 0)
                       ->orderBy('title')
                       ->get();

        $selectedMember = $request->filled('member_id')
            ? Member::find($request->member_id)
            : null;

        $selectedBook = $request->filled('book_id')
            ? Book::find($request->book_id)
            : null;

        return view('loans.create', compact('members', 'books', 'selectedMember', 'selectedBook'));
    }

    /**
     * Enregistrer un nouvel emprunt
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_id'   => 'required|exists:members,id',
            'book_id'     => 'required|exists:books,id',
            'borrowed_at' => 'required|date',
            'due_date'    => 'required|date|after:borrowed_at',
            'notes'       => 'nullable|string|max:500',
        ]);

        $member = Member::findOrFail($validated['member_id']);
        $book   = Book::findOrFail($validated['book_id']);

        if (!$member->canBorrow()) {
            return back()->withInput()
                ->with('error', 'Ce membre ne peut pas emprunter (suspendu ou quota de 5 atteint).');
        }

        if ($book->isDigital()) {
            return back()->withInput()
                ->with('error', 'Les livres numériques s\'empruntent en ligne uniquement.');
        }

        if (!$book->isAvailable()) {
            return back()->withInput()
                ->with('error', 'Ce livre n\'est pas disponible.');
        }

        $loan = Loan::create([
            'member_id'      => $member->id,
            'book_id'        => $book->id,
            'borrowed_at'    => $validated['borrowed_at'],
            'due_date'       => $validated['due_date'],
            'notes'          => $validated['notes'] ?? null,
            'status'         => 'ongoing',
            'penalty_amount' => 0.00,
        ]);

        $book->decrementAvailableCopies();

        // Si réservation notifiée existante → la marquer fulfilled
        $reservation = $member->reservations()
            ->where('book_id', $book->id)
            ->where('status', 'notified')
            ->first();

        if ($reservation) {
            $reservation->update(['status' => 'fulfilled']);
        }

        return redirect()->route('loans.show', $loan)
            ->with('success', "Emprunt enregistré avec succès pour {$member->name}.");
    }

    /**
     * Afficher les détails d'un emprunt
     */
    public function show(Loan $loan)
    {
        $loan->load(['member', 'book.category']);
        return view('loans.show', compact('loan'));
    }

    /**
     * Formulaire d'édition
     */
    public function edit(Loan $loan)
    {
        if ($loan->isReturned()) {
            return redirect()->route('loans.show', $loan)
                ->with('error', 'Impossible de modifier un emprunt déjà retourné.');
        }

        return view('loans.edit', compact('loan'));
    }

    /**
     * Mettre à jour un emprunt
     */
    public function update(Request $request, Loan $loan): RedirectResponse
    {
        if ($loan->isReturned()) {
            return back()->with('error', 'Impossible de modifier un emprunt retourné.');
        }

        $validated = $request->validate([
            'due_date' => 'required|date|after:borrowed_at',
            'notes'    => 'nullable|string|max:500',
        ]);

        $loan->update($validated);

        return redirect()->route('loans.show', $loan)
            ->with('success', 'Emprunt mis à jour avec succès.');
    }

    /**
     * Supprimer un emprunt (admin uniquement)
     */
    public function destroy(Loan $loan): RedirectResponse
    {
        if (!$loan->isReturned()) {
            return back()->with('error', 'Impossible de supprimer un emprunt en cours.');
        }

        $loan->delete();

        return redirect()->route('loans.index')
            ->with('success', 'Emprunt supprimé de l\'historique.');
    }

    /**
     * Retourner un livre
     */
    public function return(Loan $loan): RedirectResponse
    {
        if ($loan->isReturned()) {
            return back()->with('error', 'Ce livre a déjà été retourné.');
        }

        $loan->markAsReturned();

        $msg = 'Retour enregistré avec succès.';
        if ($loan->penalty_amount > 0) {
            $msg .= " Pénalité appliquée : {$loan->penalty_amount} FCFA.";
        }

        return redirect()->route('loans.show', $loan)->with('success', $msg);
    }

    /**
     * Forcer le retour d'un livre (admin)
     */

    /**
     * Prolonger un emprunt
     */
    public function extend(Loan $loan): RedirectResponse
    {
        if ($loan->isReturned()) {
            return back()->with('error', 'Impossible de prolonger un emprunt retourné.');
        }

        if ($loan->isOverdue()) {
            return back()->with('error', 'Impossible de prolonger un emprunt en retard.');
        }

        if ($loan->book->hasReservations()) {
            return back()->with('error', 'Impossible de prolonger : ce livre est réservé par un autre membre.');
        }

        $loan->update([
            'due_date' => Carbon::parse($loan->due_date)->addDays(7),
        ]);

        return redirect()->route('loans.show', $loan)
            ->with('success', 'Emprunt prolongé de 7 jours.');
    }

    /**
     * Emprunts d'un membre spécifique
     */
    public function memberLoans(Member $member)
    {
        $activeLoans = $member->activeLoans()->with('book')->get();
        $loanHistory = $member->loans()->with('book')->latest()->paginate(15);

        return view('loans.member', compact('member', 'activeLoans', 'loanHistory'));
    }

    /**
     * Mes emprunts (membre connecté)
     */
    public function myLoans()
    {
        try {
            /** @var \App\Models\Member $member */
            $member = Auth::guard('member')->user();
            
            if (!$member) {
                return redirect()->route('login')
                    ->with('error', 'Veuillez vous connecter.');
            }
            
            $activeLoans = $member->activeLoans()->with('book')->get();
            $historyLoans = $member->loans()
                ->with('book')
                ->whereNotNull('returned_at')
                ->latest()
                ->paginate(10);
            
            return view('member.loans', compact('activeLoans', 'historyLoans'));
            
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Vérifier les emprunts en retard (API)
     */
    public function checkOverdue()
    {
        $this->updateOverdueLoans();
        
        $overdueLoans = Loan::where('status', 'overdue')
            ->with(['member', 'book'])
            ->get();

        return response()->json([
            'count' => $overdueLoans->count(),
            'message' => "{$overdueLoans->count()} emprunt(s) en retard.",
        ]);
    }

    /**
     * Emprunts expirés (admin)
     */

    /**
     * Statistiques des emprunts
     */
    public function statistics()
    {
        $this->updateOverdueLoans();
        
        $stats = [
            'total'          => Loan::count(),
            'active'         => Loan::whereIn('status', ['ongoing', 'active'])->whereNull('returned_at')->count(),
            'overdue'        => Loan::where('status', 'overdue')->count(),
            'returned'       => Loan::whereNotNull('returned_at')->count(),
            'returned_today' => Loan::whereDate('returned_at', Carbon::today())->count(),
        ];

        $mostBorrowed = Book::withCount('loans')
            ->orderBy('loans_count', 'desc')
            ->limit(5)
            ->get();

        $membersWithMostLoans = Member::withCount('loans')
            ->orderBy('loans_count', 'desc')
            ->limit(5)
            ->get();

        return view('loans.statistics', compact('stats', 'mostBorrowed', 'membersWithMostLoans'));
    }

    /**
     * Emprunter un livre (membre connecté)
     */
    public function borrow(Request $request, Book $book)
    {
        /** @var \App\Models\Member $member */
        $member = Auth::guard('member')->user();

        if (!$member) {
            return redirect()->route('login')
                ->with('error', 'Vous devez être connecté pour emprunter.');
        }

        // Vérifier si le livre est disponible
        if (!$book->isAvailable()) {
            return back()->with('error', 'Ce livre n\'est pas disponible.');
        }

        // Vérifier si le membre peut emprunter
        if (!$member->canBorrow()) {
            return back()->with('error', 'Vous ne pouvez pas emprunter (trop d\'emprunts ou compte suspendu).');
        }

        // Vérifier si c'est un livre numérique
        if ($book->isDigital()) {
            return redirect()->route('catalogue.borrow-digital', $book)
                ->with('info', 'Ce livre est numérique. Utilisez l\'option d\'emprunt numérique.');
        }

        // Créer l'emprunt
        $loan = Loan::create([
            'member_id' => $member->id,
            'book_id' => $book->id,
            'borrowed_at' => now(),
            'due_date' => now()->addDays(14),
            'status' => 'ongoing'
        ]);

        // Mettre à jour le stock
        $book->decrementAvailableCopies();

        return redirect()->route('member.loans')
            ->with('success', 'Livre emprunté avec succès. À retourner avant le ' . $loan->due_date->format('d/m/Y'));
    }
    /**
 * Forcer le retour d'un livre
 */
public function forceReturn(Loan $loan): RedirectResponse
{
    if ($loan->isReturned()) {
        return back()->with('error', 'Ce livre a déjà été retourné.');
    }

    $loan->returned_at = Carbon::now();
    $loan->status = 'returned';
    $loan->save();

    // Remettre le livre disponible
    $loan->book->incrementAvailableCopies();

    return back()->with('success', 'Retour forcé effectué avec succès.');
}

/**
 * Liste des emprunts expirés
 */
public function expired(): View
{
    $loans = Loan::where('due_date', '<', Carbon::now())
        ->whereNull('returned_at')
        ->with(['member', 'book'])
        ->latest()
        ->paginate(15);
        
    return view('admin.loans.expired', compact('loans'));
}
/**
 * Annuler un emprunt (retour anticipé)
 */
public function cancel(Loan $loan): RedirectResponse
{
    /** @var \App\Models\Member $member */
    $member = Auth::guard('member')->user();

    // Vérifier que l'emprunt appartient bien au membre connecté
    if ($loan->member_id !== $member->id) {
        return back()->with('error', 'Cet emprunt ne vous appartient pas.');
    }

    // Vérifier que l'emprunt est en cours
    if ($loan->isReturned()) {
        return back()->with('error', 'Ce livre a déjà été retourné.');
    }

    // Marquer comme retourné (avec date anticipée)
    $loan->returned_at = now();
    $loan->status = 'returned';
    $loan->penalty_amount = 0; // Pas de pénalité pour retour anticipé
    $loan->save();

    // Remettre le livre disponible
    $loan->book->incrementAvailableCopies();

    return redirect()->route('member.loans')
        ->with('success', 'Emprunt annulé avec succès. Livre retourné avant l\'échéance.');
}
    
}