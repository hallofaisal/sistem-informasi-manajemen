<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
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
        $query = Category::withCount('books');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
        }

        $categories = $query->latest()->paginate(10);
        $prefix = $this->getViewPrefix();

        return view("{$prefix}.categories.index", compact('categories', 'prefix'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $prefix = $this->getViewPrefix();
        return view("{$prefix}.categories.create", compact('prefix'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:categories,code',
            'description' => 'nullable|string',
        ]);

        Category::create($validated);

        $prefix = $this->getViewPrefix();
        return redirect()->route("{$prefix}.categories.index")
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $prefix = $this->getViewPrefix();
        return view("{$prefix}.categories.edit", compact('category', 'prefix'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:categories,code,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        $prefix = $this->getViewPrefix();
        return redirect()->route("{$prefix}.categories.index")
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $prefix = $this->getViewPrefix();

        if ($category->books()->exists()) {
            return redirect()->route("{$prefix}.categories.index")
                ->with('error', 'Tidak dapat menghapus kategori yang masih memiliki buku!');
        }

        $category->delete();

        return redirect()->route("{$prefix}.categories.index")
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
