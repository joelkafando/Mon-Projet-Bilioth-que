<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Carbon\Carbon;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $query = Loan::with(['member', 'book']);
        
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->whereNull('returned_at');
            } elseif ($request->status === 'returned') {
                $query->whereNotNull('returned_at');
            } elseif ($request->status === 'overdue') {
                $query->where('due_date', '<', Carbon::now())->whereNull('returned_at');
            }
        }
        
        $loans = $query->latest()->paginate(15);
        return view('admin.loans.index', compact('loans'));
    }

    public function show(Loan $loan): View
    {
        $loan->load(['member', 'book']);
        return view('admin.loans.show', compact('loan'));
    }

    public function forceReturn(Loan $loan): RedirectResponse
    {
        if ($loan->isReturned()) {
            return back()->with('error', 'Ce livre a déjà été retourné.');
        }

        $loan->returned_at = Carbon::now();
        $loan->status = 'returned';
        $loan->save();
        $loan->book->incrementAvailableCopies();

        return back()->with('success', 'Retour forcé effectué.');
    }

    public function expired(): View
    {
        $loans = Loan::where('due_date', '<', Carbon::now())
            ->whereNull('returned_at')
            ->with(['member', 'book'])
            ->latest()
            ->paginate(15);
            
        return view('admin.loans.expired', compact('loans'));
    }
}