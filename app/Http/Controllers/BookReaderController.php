<?php
// app/Http/Controllers/BookReaderController.php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\DigitalLoan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class BookReaderController extends Controller
{
    /**
     * Lire un livre numérique (accès sécurisé)
     */
    public function read(Book $book)
    {
        // 1. Vérifier que l'utilisateur est connecté
        $member = Auth::guard('member')->user();
        
        if (!$member) {
            return redirect()->route('login')
                ->with('error', 'Vous devez être connecté pour lire un livre.');
        }
        
        // 2. Vérifier que c'est un livre numérique
        if (!$book->isDigital()) {
            return redirect()->route('catalogue.show', $book)
                ->with('error', 'Ce livre n\'est pas disponible en version numérique.');
        }
        
        // 3. Vérifier que l'utilisateur a un emprunt actif
        $digitalLoan = DigitalLoan::where('member_id', $member->id)
            ->where('book_id', $book->id)
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->first();
        
        if (!$digitalLoan) {
            return redirect()->route('catalogue.show', $book)
                ->with('error', 'Vous n\'avez pas emprunté ce livre ou l\'emprunt a expiré.');
        }
        
        // 4. Vérifier que le fichier existe
        if (!$book->file_path || !Storage::disk('protected')->exists($book->file_path)) {
            return redirect()->route('catalogue.show', $book)
                ->with('error', 'Le fichier du livre n\'est pas disponible.');
        }
        
        // 5. Générer une URL signée temporaire (valable 10 minutes)
        $signedUrl = URL::temporarySignedRoute(
            'book.stream',
            now()->addMinutes(10),
            ['book' => $book->id, 'token' => $digitalLoan->access_token]
        );
        
        // 6. Retourner la vue avec l'URL signée
        return view('reader.show', [
            'book' => $book,
            'digitalLoan' => $digitalLoan,
            'pdfUrl' => $signedUrl
        ]);
    }
    
    /**
     * Streamer le fichier PDF (appelé uniquement via URL signée)
     */
    public function stream(Request $request, Book $book, $token)
    {
        // 1. Vérifier que la signature est valide (Laravel le fait automatiquement)
        if (!$request->hasValidSignature()) {
            abort(403, 'Lien expiré ou invalide.');
        }
        
        // 2. Vérifier l'utilisateur
        $member = Auth::guard('member')->user();
        
        if (!$member) {
            abort(403, 'Non authentifié.');
        }
        
        // 3. Vérifier le token
        $digitalLoan = DigitalLoan::where('book_id', $book->id)
            ->where('access_token', $token)
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->first();
        
        if (!$digitalLoan || $digitalLoan->member_id !== $member->id) {
            abort(403, 'Accès non autorisé.');
        }
        
        // 4. Vérifier que le fichier existe
        if (!$book->file_path || !Storage::disk('protected')->exists($book->file_path)) {
            abort(404, 'Fichier non trouvé.');
        }
        
        // 5. Retourner le fichier
        $filePath = Storage::disk('protected')->path($book->file_path);
        
        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $book->title . '.pdf"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }
}