<?php
namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Loan;
use App\Models\Book;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::withCount(['activeLoans', 'reservations']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                  ->orWhere('email', 'like', "%$s%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $members = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:members,email',
            'password' => 'required|string|min:8|confirmed',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string|max:500',
            'role'     => 'sometimes|in:member,admin',
        ]);

        $validated['password']   = Hash::make($validated['password']);
        $validated['status']     = 'active';
        $validated['late_count'] = 0;
        $validated['role']       = $validated['role'] ?? 'member';

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Membre créé avec succès.');
    }

    public function show(Member $member)
    {
        $activeLoans  = $member->activeLoans()->with('book')->get();
        $loanHistory  = $member->loans()->with('book')->latest()->take(10)->get();
        $reservations = $member->activeReservations()->with('book')->get();
        $digitalLoans = $member->activeDigitalLoans()->with('book')->get();

        return view('members.show', compact(
            'member', 'activeLoans', 'loanHistory', 'reservations', 'digitalLoans'
        ));
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|unique:members,email,' . $member->id,
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'status'  => 'sometimes|in:active,suspended',
            'role'    => 'sometimes|in:member,admin',
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'string|min:8|confirmed',
            ]);
            $validated['password'] = Hash::make($request->password);
        }

        $member->update($validated);

        return redirect()->route('members.index')
            ->with('success', 'Membre mis à jour avec succès.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        if ($member->activeLoans()->exists()) {
            return back()->with('error', 'Impossible de supprimer un membre avec des emprunts en cours.');
        }

        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Membre supprimé avec succès.');
    }

    public function suspend(Member $member): RedirectResponse
    {
        $member->update(['status' => 'suspended']);

        return back()->with('success', 'Membre suspendu avec succès.');
    }

    public function activate(Member $member): RedirectResponse
    {
        $member->update([
            'status'     => 'active',
            'late_count' => 0, // Réinitialiser le compteur de retards
        ]);

        return back()->with('success', 'Membre réactivé avec succès.');
    }

    public function resetLateCount(Member $member): RedirectResponse
    {
        $member->update(['late_count' => 0]);

        return back()->with('success', 'Compteur de retards remis à zéro.');
    }
        /**
     * Dashboard membre
     */
    public function dashboard(): View
    {
        /** @var \App\Models\Member $member */
        $member = Auth::guard('member')->user();
        
        $activeLoans = $member->activeLoans()->with('book')->get();
        $pendingReservations = $member->activeReservations()->with('book')->get();
        $favorites = $member->favorites()->with('book')->latest()->take(5)->get();
        $activeDigitalLoans = $member->activeDigitalLoans()->count();

        return view('member.dashboard', compact(
            'member', 
            'activeLoans', 
            'pendingReservations', 
            'favorites',
            'activeDigitalLoans'
        ));
    }

    /**
     * Dashboard administrateur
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
}