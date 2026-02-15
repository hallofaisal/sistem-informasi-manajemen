<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Shelf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookController extends Controller
{
    /**
     * Get view prefix based on current route
     */
    private function getViewPrefix()
    {
        $routeName = request()->route()->getName();
        if (str_starts_with($routeName, 'librarian.')) {
            return 'librarian';
        }
        return 'admin';
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Book::with(['category', 'shelf']);

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%")
                  ->orWhere('publisher', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        // Filter by availability
        if ($request->has('availability') && $request->availability != '') {
            $query->where('is_available', $request->availability);
        }

        $books = $query->latest()->paginate(10);
        $categories = Category::all();

        $prefix = $this->getViewPrefix();
        return view("{$prefix}.books.index", compact('books', 'categories', 'prefix'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $shelves = Shelf::all();
        $prefix = $this->getViewPrefix();
        return view("{$prefix}.books.create", compact('categories', 'shelves', 'prefix'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|digits:13|unique:books,isbn',
            'publisher' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'category_id' => 'required|exists:categories,id',
            'shelf_id' => 'required|exists:shelves,id',
            'stock' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Generate barcode automatically
        $validated['barcode'] = 'BC' . str_pad((Book::count() + 1), 6, '0', STR_PAD_LEFT);
        $validated['available'] = $validated['stock'];
        $validated['is_available'] = $validated['stock'] > 0;

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        Book::create($validated);

        $prefix = $this->getViewPrefix();
        return redirect()->route("{$prefix}.books.index")
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        $book->load(['category', 'shelf', 'borrowings.member.user']);
        $prefix = $this->getViewPrefix();
        return view("{$prefix}.books.show", compact('book', 'prefix'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        $categories = Category::all();
        $shelves = Shelf::all();
        $prefix = $this->getViewPrefix();
        return view("{$prefix}.books.edit", compact('book', 'categories', 'shelves', 'prefix'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|digits:13|unique:books,isbn,' . $book->id,
            'publisher' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'category_id' => 'required|exists:categories,id',
            'shelf_id' => 'required|exists:shelves,id',
            'stock' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Update available count based on new stock
        $borrowedCount = $book->stock - $book->available;
        $validated['available'] = $validated['stock'] - $borrowedCount;
        $validated['is_available'] = $validated['available'] > 0;

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            // Delete old cover if exists
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $book->update($validated);

        $prefix = $this->getViewPrefix();
        return redirect()->route("{$prefix}.books.index")
            ->with('success', 'Buku berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $prefix = $this->getViewPrefix();

        // Check if book has active borrowings
        if ($book->borrowings()->where('status', 'borrowed')->exists()) {
            return redirect()->route("{$prefix}.books.index")
                ->with('error', 'Tidak dapat menghapus buku yang sedang dipinjam!');
        }

        // Delete cover image if exists
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $book->delete();

        return redirect()->route("{$prefix}.books.index")
            ->with('success', 'Buku berhasil dihapus!');
    }
}
