<?php
namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['category', 'provider']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('author', 'like', "%$search%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $books      = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('catalogue.index', compact('books', 'categories'));
    }

    public function show(Book $book)
    {
        $book->load(['category', 'provider']);

        $availability = $book->isDigital()
            ? [
                'type'            => 'digital',
                'can_borrow'      => $book->canBorrowDigital(),
                'slots_remaining' => $book->max_simultaneous_loans - $book->activeDigitalLoansCount(),
                'licence_valid'   => $book->isLicenceValid(),
              ]
            : [
                'type'               => 'physical',
                'available_quantity' => $book->available_copies,
              ];

        return view('catalogue.show', compact('book', 'availability'));
    }

    public function location()
    {
        $libraryInfo = [
            'name'      => config('library.name'),
            'address'   => config('library.address'),
            'phone'     => config('library.phone'),
            'email'     => config('library.email'),
            'latitude'  => config('library.latitude'),
            'longitude' => config('library.longitude'),
            'hours'     => config('library.hours'),
        ];

        return view('catalogue.location', compact('libraryInfo'));
    }
}