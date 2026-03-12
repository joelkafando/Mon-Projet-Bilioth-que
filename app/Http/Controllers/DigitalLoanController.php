<?php
namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\DigitalLoan;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DigitalLoanController extends Controller
{
    private function getMember(): Member
    {
        $user = Auth::guard('member')->user() ?? Auth::user();
        if (!$user) abort(401, 'Non authentifié.');
        if ($user instanceof Member) return $user;
        return Member::where('email', $user->email)->firstOrFail();
    }

    public function borrow(Book $book): RedirectResponse
    {
        $member = $this->getMember();

        if (!$book->isDigital()) {
            return back()->with('error', 'Ce livre n\'est pas disponible en version numérique.');
        }

        if (!$book->isLicenceValid()) {
            return back()->with('error', 'La licence de ce livre est expirée.');
        }

        if (!$book->canBorrowDigital()) {
            return back()->with('error', 'Toutes les licences sont utilisées. Réessayez plus tard.');
        }

        if ($member->isSuspended()) {
            return back()->with('error', 'Votre compte est suspendu.');
        }

        if (!$member->canBorrowDigital()) {
            return back()->with('error', 'Quota d\'emprunts numériques atteint (3 maximum).');
        }

        // Vérifier que le contenu est accessible
        if (!$book->canDownload()) {
            return back()->with('error', 'Le contenu de ce livre n\'est pas accessible actuellement.');
        }

        $existing = DigitalLoan::where('member_id', $member->id)
            ->where('book_id', $book->id)
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->first();

        if ($existing) {
            return redirect()->route('digital.read', $existing->access_token)
                ->with('info', 'Vous avez déjà un accès actif à ce livre.');
        }

        $loan = DigitalLoan::create([
            'member_id'    => $member->id,
            'book_id'      => $book->id,
            'access_token' => Str::random(64),
            'expires_at'   => now()->addDays(14),
            'is_active'    => true,
        ]);

        return redirect()->route('digital.read', $loan->access_token)
            ->with('success', 'Accès accordé pour 14 jours. Bonne lecture !');
    }

    public function read(string $token)
    {
        $member = $this->getMember();

        $loan = DigitalLoan::where('access_token', $token)
            ->where('member_id', $member->id)
            ->with('book')
            ->first();

        if (!$loan) {
            return redirect()->route('catalogue.index')
                ->with('error', 'Accès invalide ou non autorisé.');
        }

        if (!$loan->isValid()) {
            return redirect()->route('catalogue.index')
                ->with('error', 'Votre accès à ce livre a expiré.');
        }

        $book = $loan->book;

        // Vérifier le type de source
        if ($book->isExternal()) {
            // Rediriger vers la vue pour les URLs externes
            return view('digital.reader-external', compact('book', 'loan'));
        } else {
            // Livre uploadé - vérifier que le fichier existe
            if (!$book->encrypted_file_path || !Storage::disk('protected')->exists($book->encrypted_file_path)) {
                return redirect()->route('catalogue.index')
                    ->with('error', 'Le fichier de ce livre n\'est plus disponible.');
            }
            
            return view('digital.reader', compact('book', 'loan'));
        }
    }

    /**
     * Télécharger ou rediriger vers le livre numérique
     */
    public function download(string $token)
    {
        $member = $this->getMember();

        $loan = DigitalLoan::where('access_token', $token)
            ->where('member_id', $member->id)
            ->with('book')
            ->first();

        if (!$loan) {
            return redirect()->route('catalogue.index')
                ->with('error', 'Accès invalide ou non autorisé.');
        }

        if (!$loan->isValid()) {
            return redirect()->route('catalogue.index')
                ->with('error', 'Votre accès à ce livre a expiré.');
        }

        $book = $loan->book;

        if ($book->isExternal()) {
            // Pour une URL externe, rediriger
            return redirect()->away($book->external_url);
        } else {
            // Pour un fichier uploadé, forcer le téléchargement
            if (!Storage::disk('protected')->exists($book->encrypted_file_path)) {
                abort(404, 'Fichier non trouvé');
            }

            $extension = pathinfo($book->encrypted_file_path, PATHINFO_EXTENSION);
            $filename = Str::slug($book->title) . '.' . ($extension ?: 'pdf');

            return response()->download(
                Storage::disk('protected')->path($book->encrypted_file_path),
                $filename,
                [
                    'Content-Type' => 'application/octet-stream',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                ]
            );
        }
    }

    /**
     * Streamer le livre (pour visualisation dans le navigateur)
     */
    public function stream(Book $book, string $token)
    {
        $member = $this->getMember();

        $loan = DigitalLoan::where('access_token', $token)
            ->where('member_id', $member->id)
            ->where('book_id', $book->id)
            ->first();

        if (!$loan || !$loan->isValid()) {
            abort(403, 'Accès non autorisé ou expiré.');
        }

        if ($book->isExternal()) {
            // Rediriger vers l'URL externe
            return redirect()->away($book->external_url);
        }

        // Streamer le fichier uploadé
        $filePath = $book->encrypted_file_path;
        
        if (!Storage::disk('protected')->exists($filePath)) {
            abort(404, 'Fichier non trouvé.');
        }

        return response()->file(
            Storage::disk('protected')->path($filePath),
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $book->title . '.pdf"',
                'X-Robots-Tag' => 'noindex, nofollow',
                'Cache-Control' => 'private, no-cache, must-revalidate'
            ]
        );
    }

    public function revoke(DigitalLoan $loan): RedirectResponse
    {
        $member = $this->getMember();

        if ($loan->member_id !== $member->id) {
            abort(403, 'Action non autorisée.');
        }

        $loan->update(['is_active' => false]);

        return redirect()->route('member.digital-loans')
            ->with('success', 'Emprunt numérique retourné.');
    }

    public function myLoans(): View
    {
        $member = $this->getMember();

        $activeLoans = DigitalLoan::with('book')
            ->where('member_id', $member->id)
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->orderByDesc('created_at')
            ->get();

        $expiredLoans = DigitalLoan::with('book')
            ->where('member_id', $member->id)
            ->where(function ($q) {
                $q->where('is_active', false)
                  ->orWhere('expires_at', '<=', now());
            })
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('digital.my-loans', compact('activeLoans', 'expiredLoans'));
    }

    /**
     * Liste TOUS les emprunts numériques (pour admin)
     */
    public function adminIndex(Request $request): View
    {
        $query = DigitalLoan::with(['member', 'book'])
            ->latest();
        
        // Filtre par recherche (membre ou livre)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('member', function($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('book', function($q2) use ($search) {
                    $q2->where('title', 'like', "%{$search}%")
                      ->orWhere('author', 'like', "%{$search}%");
                });
            });
        }
        
        // Filtre par statut
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true)
                      ->where('expires_at', '>', now());
            } elseif ($request->status === 'expired') {
                $query->where(function($q) {
                    $q->where('is_active', false)
                      ->orWhere('expires_at', '<=', now());
                });
            } elseif ($request->status === 'revoked') {
                $query->where('is_active', false);
            }
        }
        
        // Filtre par date
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $digitalLoans = $query->paginate(15)->withQueryString();
        
        // Statistiques pour le dashboard admin
        $stats = [
            'total' => DigitalLoan::count(),
            'active' => DigitalLoan::where('is_active', true)->where('expires_at', '>', now())->count(),
            'expired' => DigitalLoan::where('is_active', false)->orWhere('expires_at', '<=', now())->count(),
            'today' => DigitalLoan::whereDate('created_at', today())->count(),
        ];
        
        return view('admin.digital-loans.index', compact('digitalLoans', 'stats'));
    }

    /**
     * Révoquer un emprunt numérique (admin)
     */
    public function adminRevoke(DigitalLoan $loan): RedirectResponse
    {
        $loan->update([
            'is_active' => false,
            'expires_at' => now(), // Expire immédiatement
        ]);
        
        return redirect()->route('admin.digital-loans.index')
            ->with('success', "Emprunt de '{$loan->book->title}' par {$loan->member->name} révoqué avec succès.");
    }

    /**
     * Supprimer un emprunt numérique (admin)
     */
    public function adminDestroy(DigitalLoan $loan): RedirectResponse
    {
        $bookTitle = $loan->book->title;
        $memberName = $loan->member->name;
        
        $loan->delete();
        
        return redirect()->route('admin.digital-loans.index')
            ->with('success', "Emprunt de '{$bookTitle}' par {$memberName} supprimé définitivement.");
    }
}