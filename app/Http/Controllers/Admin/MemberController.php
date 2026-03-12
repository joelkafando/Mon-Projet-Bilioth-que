<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    /**
     * Liste des membres
     */
    public function index(Request $request): View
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

        return view('admin.members.index', compact('members'));
    }

    /**
     * Afficher les détails d'un membre
     */
    public function show(Member $member): View
    {
        $member->load([
            'activeLoans.book',
            'activeReservations.book',
            'digitalLoans.book'
        ]);

        $activeLoans   = $member->activeLoans()->with('book')->get();
        $loanHistory   = $member->loans()->with('book')->latest()->take(10)->get();
        $reservations  = $member->activeReservations()->with('book')->get();
        $digitalLoans  = $member->digitalLoans()->with('book')->latest()->get();

        return view('admin.members.show', compact(
            'member', 
            'activeLoans', 
            'loanHistory', 
            'reservations',
            'digitalLoans'
        ));
    }

    /**
     * Formulaire d'édition
     */
    public function edit(Member $member): View
    {
        return view('admin.members.edit', compact('member'));
    }

    /**
     * Mettre à jour un membre
     */
    public function update(Request $request, Member $member): RedirectResponse
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|unique:members,email,' . $member->id,
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'role'    => 'required|in:admin,member',
            'status'  => 'required|in:active,suspended',
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'string|min:8|confirmed'
            ]);
            $validated['password'] = Hash::make($request->password);
        }

        $member->update($validated);

        return redirect()->route('admin.members.show', $member)
            ->with('success', 'Membre mis à jour avec succès.');
    }

    /**
     * Supprimer un membre
     */
    public function destroy(Member $member): RedirectResponse
    {
        if ($member->activeLoans()->exists()) {
            return back()->with('error', 'Impossible de supprimer un membre avec des emprunts en cours.');
        }

        $member->delete();

        return redirect()->route('admin.members.index')
            ->with('success', 'Membre supprimé avec succès.');
    }

    /**
     * Suspendre un membre
     */
    public function suspend(Member $member): RedirectResponse
    {
        $member->update(['status' => 'suspended']);
        
        return back()->with('success', 'Membre suspendu avec succès.');
    }

    /**
     * Activer un membre
     */
    public function activate(Member $member): RedirectResponse
    {
        $member->update(['status' => 'active']);
        
        return back()->with('success', 'Membre activé avec succès.');
    }

    /**
     * Basculer le statut (actif/suspendu)
     */
    public function toggleSuspend(Member $member): RedirectResponse
    {
        $newStatus = $member->status === 'active' ? 'suspended' : 'active';

        $member->update([
            'status'     => $newStatus,
            'late_count' => $newStatus === 'active' ? 0 : $member->late_count,
        ]);

        $message = $newStatus === 'suspended' 
            ? 'Membre suspendu avec succès.' 
            : 'Membre réactivé avec succès.';

        return back()->with('success', $message);
    }

    /**
     * Voir les emprunts d'un membre
     */
    public function loans(Member $member): View
    {
        $loans = Loan::where('member_id', $member->id)
            ->with('book')
            ->latest()
            ->paginate(15);
            
        return view('admin.members.loans', compact('member', 'loans'));
    }

    /**
     * Réinitialiser le compteur de retards
     */
    public function resetLateCount(Member $member): RedirectResponse
    {
        $member->update(['late_count' => 0]);
        
        return back()->with('success', 'Compteur de retards réinitialisé.');
    }
}