<?php
// app/Http/Controllers/Admin/BookUploadController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class BookUploadController extends Controller
{
    /**
     * Afficher le formulaire d'upload (deux options)
     */
    public function create(): View
    {
        // Livres numériques sans fichier PDF (pour upload secondaire)
        $booksWithoutFile = Book::where('type', 'digital')
            ->whereNull('file_path')
            ->orderBy('title')
            ->get();
            
        return view('admin.books.upload', compact('booksWithoutFile'));
    }

    /**
     * OPTION 1: Uploader un fichier PDF pour un livre existant
     */
    public function uploadForExisting(Request $request): RedirectResponse
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'pdf_file' => 'required|file|mimes:pdf|max:20480', // 20MB max
        ]);

        $book = Book::findOrFail($request->book_id);

        // Vérifier que c'est bien un livre numérique
        if (!$book->isDigital()) {
            return back()->with('error', 'Ce livre n\'est pas de type numérique.');
        }

        // Supprimer l'ancien fichier s'il existe
        if ($book->file_path) {
            Storage::disk('protected')->delete($book->file_path);
        }

        $file = $request->file('pdf_file');
        
        // Générer un nom unique et sécurisé
        $filename = time() . '_' . uniqid() . '.pdf';
        $path = $file->storeAs('books', $filename, 'protected');

        $book->update([
            'file_path' => $path,
            'file_type' => 'pdf',
            'file_size' => $file->getSize(),
        ]);

        return redirect()->route('admin.books.show', $book)
            ->with('success', 'Fichier PDF uploadé avec succès. Taille: ' . round($file->getSize() / 1024 / 1024, 2) . ' MB');
    }

    /**
     * OPTION 2: Créer un nouveau livre numérique avec PDF
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:150',
            'isbn' => 'required|string|max:20|unique:books',
            'description' => 'nullable|string',
            'published_year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'publisher' => 'nullable|string|max:150',
            'total_copies' => 'required|integer|min:1',
            'pdf_file' => 'required|file|mimes:pdf|max:20480', // 20MB max
        ]);

        // Gérer l'upload du PDF
        $file = $request->file('pdf_file');
        
        // Générer un nom unique
        $filename = time() . '_' . uniqid() . '.pdf';
        
        // Stocker dans le disque protégé
        $path = $file->storeAs('books', $filename, 'protected');
        
        // Créer le livre
        $book = Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'isbn' => $request->isbn,
            'description' => $request->description,
            'published_year' => $request->published_year,
            'publisher' => $request->publisher,
            'total_copies' => $request->total_copies,
            'available_copies' => $request->total_copies,
            'type' => 'digital',
            'file_path' => $path,
            'file_type' => 'pdf',
            'file_size' => $file->getSize(),
        ]);
        
        return redirect()->route('admin.books.show', $book)
            ->with('success', 'Livre numérique créé avec succès. Fichier: ' . $filename);
    }

    /**
     * Liste des livres numériques
     */
    public function index(): View
    {
        $books = Book::where('type', 'digital')
            ->withCount('digitalLoans')
            ->latest()
            ->paginate(15);
            
        return view('admin.books.digital', compact('books'));
    }

    /**
     * Supprimer uniquement le fichier PDF d'un livre
     */
    public function destroyFile(Book $book): RedirectResponse
    {
        if (!$book->isDigital()) {
            return back()->with('error', 'Ce livre n\'est pas de type numérique.');
        }

        if ($book->file_path && Storage::disk('protected')->exists($book->file_path)) {
            Storage::disk('protected')->delete($book->file_path);
            $book->update([
                'file_path' => null, 
                'file_size' => null, 
                'file_type' => null
            ]);
            
            return back()->with('success', 'Fichier PDF supprimé avec succès.');
        }
        
        return back()->with('error', 'Aucun fichier associé à ce livre.');
    }

    /**
     * Supprimer un livre numérique (avec son fichier)
     */
    public function destroy(Book $book): RedirectResponse
    {
        // Vérifier s'il y a des emprunts actifs
        if ($book->activeDigitalLoans()->exists()) {
            return back()->with('error', 'Impossible de supprimer un livre avec des emprunts en cours.');
        }

        // Supprimer le fichier PDF
        if ($book->file_path) {
            Storage::disk('protected')->delete($book->file_path);
        }
        
        $book->delete();
        
        return redirect()->route('admin.books.digital')
            ->with('success', 'Livre numérique supprimé avec succès.');
    }
}