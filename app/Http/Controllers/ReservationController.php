<?php
namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Book;
use App\Models\Member;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReservationController extends Controller
{
    // ─── Helper universel guard ───────────────────────────────────
    private function getAuthMember(): ?Member
    {
        $user = Auth::guard('member')->user() ?? Auth::user();
        if (!$user) return null;
        if ($user instanceof Member) return $user;
        return Member::where('email', $user->email)->first();
    }

    public function index(Request $request)
    {
        // Expirer automatiquement les réservations échues
        Reservation::where('expires_at', '<', Carbon::now())
            ->whereIn('status', ['pending', 'notified'])
            ->update(['status' => 'expired']);

        $query = Reservation::with(['member', 'book']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('member_id')) {
            $query->where('member_id', $request->member_id);
        }

        if ($request->filled('book_id')) {
            $query->where('book_id', $request->book_id);
        }

        if ($request->boolean('expired_only')) {
            $query->where('status', 'expired');
        }

        $reservations = $query->latest()->paginate(15)->withQueryString();
        $members      = Member::orderBy('name')->get();
        $books        = Book::orderBy('title')->get();

        return view('reservations.index', compact('reservations', 'members', 'books'));
    }

    public function create(Request $request)
    {
        $members = Member::where('status', 'active')->orderBy('name')->get();
        $books   = Book::where('type', 'physical')
                       ->where('available_copies', 0)
                       ->orderBy('title')
                       ->get();

        $selectedMember = $request->filled('member_id')
            ? Member::find($request->member_id)
            : null;

        $selectedBook = $request->filled('book_id')
            ? Book::find($request->book_id)
            : null;

        return view('reservations.create', compact('members', 'books', 'selectedMember', 'selectedBook'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id'   => 'required|exists:books,id',
        ]);

        $member = Member::findOrFail($validated['member_id']);
        $book   = Book::findOrFail($validated['book_id']);

        if ($book->isDigital()) {
            return back()->withInput()
                ->with('error', 'Les livres numériques ne se réservent pas.');
        }

        if ($book->isAvailable()) {
            return back()->withInput()
                ->with('error', 'Ce livre est disponible — empruntez-le directement.');
        }

        $existing = Reservation::where('member_id', $member->id)
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'notified'])
            ->exists();

        if ($existing) {
            return back()->withInput()
                ->with('error', 'Ce membre a déjà une réservation active pour ce livre.');
        }

        Reservation::create([
            'member_id'  => $member->id,
            'book_id'    => $book->id,
            'status'     => 'pending',
            'expires_at' => Carbon::now()->addDays(7),
        ]);

        return redirect()->route('reservations.index')
            ->with('success', 'Réservation créée avec succès.');
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['member', 'book']);
        return view('reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        if (!in_array($reservation->status, ['pending', 'notified'])) {
            return redirect()->route('reservations.show', $reservation)
                ->with('error', 'Impossible de modifier une réservation terminée ou expirée.');
        }

        $members = Member::where('status', 'active')->orderBy('name')->get();
        $books   = Book::orderBy('title')->get();

        return view('reservations.edit', compact('reservation', 'members', 'books'));
    }

    public function update(Request $request, Reservation $reservation): RedirectResponse
    {
        if (!in_array($reservation->status, ['pending', 'notified'])) {
            return back()->with('error', 'Impossible de modifier cette réservation.');
        }

        $validated = $request->validate([
            'member_id'  => 'required|exists:members,id',
            'book_id'    => 'required|exists:books,id',
            'expires_at' => 'required|date|after:today',
            'status'     => 'required|in:pending,notified',
        ]);

        $exists = Reservation::where('member_id', $validated['member_id'])
            ->where('book_id', $validated['book_id'])
            ->where('id', '!=', $reservation->id)
            ->whereIn('status', ['pending', 'notified'])
            ->exists();

        if ($exists) {
            return back()->withInput()
                ->with('error', 'Une réservation active existe déjà pour ce membre et ce livre.');
        }

        $reservation->update($validated);

        return redirect()->route('reservations.show', $reservation)
            ->with('success', 'Réservation mise à jour avec succès.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reservation->delete();

        return redirect()->route('reservations.index')
            ->with('success', 'Réservation supprimée avec succès.');
    }

    public function markAsNotified(Reservation $reservation): RedirectResponse
    {
        if ($reservation->status !== 'pending') {
            return back()->with('error', 'Seules les réservations en attente peuvent être notifiées.');
        }

        if ($reservation->isExpired()) {
            $reservation->update(['status' => 'expired']);
            return back()->with('error', 'Cette réservation a expiré.');
        }

        $reservation->update([
            'status'       => 'notified',
            'notified_at'  => Carbon::now(),
            'expires_at'   => Carbon::now()->addDays(3), // 3 jours pour venir récupérer
        ]);

        return back()->with('success', 'Membre notifié. Il a 3 jours pour récupérer le livre.');
    }

    public function markAsFulfilled(Reservation $reservation): RedirectResponse
    {
        if ($reservation->status !== 'notified') {
            return back()->with('error', 'Seules les réservations notifiées peuvent être fulfillées.');
        }

        if ($reservation->isExpired()) {
            $reservation->update(['status' => 'expired']);
            return back()->with('error', 'Cette réservation a expiré.');
        }

        // Créer l'emprunt automatiquement
        if ($reservation->book->isAvailable()) {
            $loan = Loan::create([
                'member_id'      => $reservation->member_id,
                'book_id'        => $reservation->book_id,
                'borrowed_at'    => Carbon::today(),
                'due_date'       => Carbon::today()->addDays(14),
                'status'         => 'ongoing',
                'penalty_amount' => 0.00,
            ]);

            $reservation->book->decrementAvailableCopies();
            $reservation->update(['status' => 'fulfilled']);

            return redirect()->route('loans.show', $loan)
                ->with('success', 'Réservation honorée et emprunt créé automatiquement.');
        }

        return back()->with('error', 'Le livre n\'est plus disponible.');
    }

    public function cleanupExpired(): RedirectResponse
    {
        $count = Reservation::where('expires_at', '<', Carbon::now())
            ->whereIn('status', ['pending', 'notified'])
            ->update(['status' => 'expired']);

        return redirect()->route('reservations.index')
            ->with('success', "$count réservation(s) expirée(s) nettoyée(s).");
    }

    public function myReservations()
    {
        $member = $this->getAuthMember();

        if (!$member) {
            return redirect()->route('login')
                ->with('error', 'Veuillez vous connecter.');
        }

        $reservations = Reservation::where('member_id', $member->id)
            ->with('book')
            ->latest()
            ->paginate(10);

        return view('reservations.my-reservations', compact('reservations'));
    }

    public function cancel(Reservation $reservation): RedirectResponse
    {
        $member = $this->getAuthMember();

        if (!$member) {
            return redirect()->route('login');
        }

        // Admin peut tout annuler, membre seulement les siennes
        if (!$member->isAdmin() && $reservation->member_id !== $member->id) {
            return back()->with('error', 'Vous n\'êtes pas autorisé à annuler cette réservation.');
        }

        if (!in_array($reservation->status, ['pending', 'notified'])) {
            return back()->with('error', 'Cette réservation ne peut pas être annulée.');
        }

        $reservation->delete();

        return redirect()->route('reservations.my')
            ->with('success', 'Réservation annulée avec succès.');
    }
}