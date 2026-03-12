<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Afficher la liste des catégories
     */
    public function index()
    {
        $categories = Category::withCount('books')
            ->latest()
            ->paginate(10);
        
        return view('categories.index', compact('categories'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Enregistrer une nouvelle catégorie
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories'
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie créée avec succès.');
    }

    /**
     * Afficher les détails d'une catégorie (avec ses livres)
     */
    public function show(Category $category)
    {
        $books = $category->books()
            ->withCount('activeLoans')
            ->latest()
            ->paginate(12);
        
        return view('categories.show', compact('category', 'books'));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Mettre à jour une catégorie
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie mise à jour avec succès.');
    }

    /**
     * Supprimer une catégorie
     */
    public function destroy(Category $category)
    {
        // Vérifier si des livres sont attachés à cette catégorie
        if ($category->books()->exists()) {
            return back()->with('error', 
                'Impossible de supprimer une catégorie qui contient des livres.');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie supprimée avec succès.');
    }

    /**
     * Méthode API pour la recherche AJAX
     */
    public function search(Request $request)
    {
        $search = $request->get('q');
        
        $categories = Category::where('name', 'like', "%{$search}%")
            ->withCount('books')
            ->limit(10)
            ->get();
        
        return response()->json($categories);
    }
}