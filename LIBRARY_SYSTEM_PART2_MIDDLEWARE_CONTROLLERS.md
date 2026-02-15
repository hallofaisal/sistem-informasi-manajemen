# Sistem Informasi Manajemen Perpustakaan - Part 2
## Middleware, Controllers, dan Routes

---

## Middleware

### 1. Admin Middleware

File: `app/Http/Middleware/IsAdmin.php`

mysql -u root -p

CREATE DATABASE library_db;
exit;

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized. Admin access only.');
        }

        return $next($request);
    }
}
```

### 2. Librarian Middleware

File: `app/Http/Middleware/IsLibrarian.php`

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsLibrarian
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || (!auth()->user()->isAdmin() && !auth()->user()->isLibrarian())) {
            abort(403, 'Unauthorized. Librarian access only.');
        }

        return $next($request);
    }
}
```

### 3. Member Middleware

File: `app/Http/Middleware/IsMember.php`

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsMember
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isMember()) {
            abort(403, 'Unauthorized. Member access only.');
        }

        return $next($request);
    }
}
```

### 4. Register Middleware di Bootstrap

File: `bootstrap/app.php`

```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => \App\Http\Middleware\IsAdmin::class,
            'librarian' => \App\Http\Middleware\IsLibrarian::class,
            'member' => \App\Http\Middleware\IsMember::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
```

---

## Controllers

### 1. Dashboard Controller

File: `app/Http/Controllers/DashboardController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
use App\Models\Fine;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin() || $user->isLibrarian()) {
            return $this->adminDashboard();
        }

        return $this->memberDashboard();
    }

    private function adminDashboard()
    {
        $stats = [
            'total_books' => Book::count(),
            'total_members' => Member::count(),
            'active_borrowings' => Borrowing::borrowed()->count(),
            'overdue_books' => Borrowing::overdue()->count(),
            'total_fines' => Fine::unpaid()->sum('amount'),
            'available_books' => Book::available()->count(),
        ];

        $recentBorrowings = Borrowing::with(['member.user', 'book'])
            ->latest()
            ->take(10)
            ->get();

        $popularBooks = Book::withCount('borrowings')
            ->orderBy('borrowings_count', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.admin', compact('stats', 'recentBorrowings', 'popularBooks'));
    }

    private function memberDashboard()
    {
        $member = auth()->user()->member;

        $activeBorrowings = $member->activeBorrowings()->with('book')->get();
        $borrowingHistory = $member->borrowings()->with('book')
            ->latest()
            ->take(10)
            ->get();
        $unpaidFines = $member->unpaidFines()->with('return.borrowing.book')->get();

        return view('dashboard.member', compact('activeBorrowings', 'borrowingHistory', 'unpaidFines'));
    }
}
```

### 2. Book Controller

File: `app/Http/Controllers/BookController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Shelf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['category', 'shelf']);

        if ($request->has('search')) {
            $query->search($request->search);
        }

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('shelf_id')) {
            $query->where('shelf_id', $request->shelf_id);
        }

        if ($request->has('available')) {
            $query->available();
        }

        $books = $query->paginate(15);
        $categories = Category::all();
        $shelves = Shelf::all();

        return view('books.index', compact('books', 'categories', 'shelves'));
    }

    public function create()
    {
        $categories = Category::all();
        $shelves = Shelf::all();

        return view('books.create', compact('categories', 'shelves'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'isbn' => 'required|string|size:13|unique:books',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'pages' => 'nullable|integer|min:1',
            'language' => 'required|string',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'category_id' => 'required|exists:categories,id',
            'shelf_id' => 'required|exists:shelves,id',
            'stock' => 'required|integer|min:1',
        ]);

        // Generate unique barcode
        $validated['barcode'] = 'BK' . time() . rand(1000, 9999);
        $validated['available'] = $validated['stock'];
        $validated['is_available'] = $validated['stock'] > 0;

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/covers', $filename);
            $validated['cover_image'] = $filename;
        }

        $book = Book::create($validated);

        // Generate QR Code
        $this->generateQRCode($book);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan');
    }

    public function show(Book $book)
    {
        $book->load(['category', 'shelf', 'borrowings.member.user']);
        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        $shelves = Shelf::all();

        return view('books.edit', compact('book', 'categories', 'shelves'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'isbn' => 'required|string|size:13|unique:books,isbn,' . $book->id,
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'pages' => 'nullable|integer|min:1',
            'language' => 'required|string',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'category_id' => 'required|exists:categories,id',
            'shelf_id' => 'required|exists:shelves,id',
            'stock' => 'required|integer|min:' . $book->borrowed_count,
        ]);

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            // Delete old cover
            if ($book->cover_image) {
                Storage::delete('public/covers/' . $book->cover_image);
            }

            $file = $request->file('cover_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/covers', $filename);
            $validated['cover_image'] = $filename;
        }

        // Update available stock
        $borrowedCount = $book->stock - $book->available;
        $validated['available'] = $validated['stock'] - $borrowedCount;
        $validated['is_available'] = $validated['available'] > 0;

        $book->update($validated);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil diupdate');
    }

    public function destroy(Book $book)
    {
        if ($book->activeBorrowings()->count() > 0) {
            return back()->with('error', 'Buku tidak dapat dihapus karena sedang dipinjam');
        }

        // Delete cover image
        if ($book->cover_image) {
            Storage::delete('public/covers/' . $book->cover_image);
        }

        // Delete QR code
        Storage::delete('public/qrcodes/' . $book->barcode . '.png');

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil dihapus');
    }

    public function downloadQRCode(Book $book)
    {
        $path = storage_path('app/public/qrcodes/' . $book->barcode . '.png');

        if (!file_exists($path)) {
            $this->generateQRCode($book);
        }

        return response()->download($path);
    }

    private function generateQRCode(Book $book)
    {
        $qrCode = QrCode::format('png')
            ->size(300)
            ->margin(1)
            ->generate($book->barcode);

        Storage::put('public/qrcodes/' . $book->barcode . '.png', $qrCode);
    }
}
```

### 3. Category Controller

File: `app/Http/Controllers/CategoryController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('books')->paginate(15);
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:categories',
            'description' => 'nullable|string',
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:categories,code,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy(Category $category)
    {
        if ($category->books()->count() > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki buku');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus');
    }
}
```

### 4. Shelf Controller

File: `app/Http/Controllers/ShelfController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Shelf;
use Illuminate\Http\Request;

class ShelfController extends Controller
{
    public function index()
    {
        $shelves = Shelf::withCount('books')->paginate(15);
        return view('shelves.index', compact('shelves'));
    }

    public function create()
    {
        return view('shelves.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:shelves',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        Shelf::create($validated);

        return redirect()->route('shelves.index')
            ->with('success', 'Rak berhasil ditambahkan');
    }

    public function edit(Shelf $shelf)
    {
        return view('shelves.edit', compact('shelf'));
    }

    public function update(Request $request, Shelf $shelf)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:shelves,code,' . $shelf->id,
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:' . $shelf->books_count,
            'description' => 'nullable|string',
        ]);

        $shelf->update($validated);

        return redirect()->route('shelves.index')
            ->with('success', 'Rak berhasil diupdate');
    }

    public function destroy(Shelf $shelf)
    {
        if ($shelf->books()->count() > 0) {
            return back()->with('error', 'Rak tidak dapat dihapus karena masih berisi buku');
        }

        $shelf->delete();

        return redirect()->route('shelves.index')
            ->with('success', 'Rak berhasil dihapus');
    }
}
```

### 5. Member Controller

File: `app/Http/Controllers/MemberController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::with('user');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%");
            })->orWhere('member_code', 'like', "%{$request->search}%");
        }

        $members = $query->paginate(15);

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'student_id' => 'nullable|string|unique:members',
            'join_date' => 'required|date',
            'expired_date' => 'nullable|date|after:join_date',
            'max_borrow' => 'required|integer|min:1|max:10',
        ]);

        // Create user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'member',
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'is_active' => true,
        ]);

        // Create member
        Member::create([
            'user_id' => $user->id,
            'member_code' => 'M' . date('Ymd') . str_pad($user->id, 4, '0', STR_PAD_LEFT),
            'student_id' => $validated['student_id'] ?? null,
            'join_date' => $validated['join_date'],
            'expired_date' => $validated['expired_date'] ?? now()->addYear(),
            'status' => 'active',
            'max_borrow' => $validated['max_borrow'],
        ]);

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil ditambahkan');
    }

    public function show(Member $member)
    {
        $member->load([
            'user',
            'borrowings.book',
            'activeBorrowings.book',
            'fines.return.borrowing.book'
        ]);

        return view('members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        $member->load('user');
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $member->user_id,
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'student_id' => 'nullable|string|unique:members,student_id,' . $member->id,
            'expired_date' => 'nullable|date',
            'status' => 'required|in:active,inactive,suspended',
            'max_borrow' => 'required|integer|min:1|max:10',
        ]);

        // Update user
        $member->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);

        // Update member
        $member->update([
            'student_id' => $validated['student_id'] ?? null,
            'expired_date' => $validated['expired_date'],
            'status' => $validated['status'],
            'max_borrow' => $validated['max_borrow'],
        ]);

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil diupdate');
    }

    public function destroy(Member $member)
    {
        if ($member->activeBorrowings()->count() > 0) {
            return back()->with('error', 'Anggota tidak dapat dihapus karena masih memiliki pinjaman aktif');
        }

        if ($member->unpaidFines()->count() > 0) {
            return back()->with('error', 'Anggota tidak dapat dihapus karena masih memiliki denda yang belum dibayar');
        }

        $user = $member->user;
        $member->delete();
        $user->delete();

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil dihapus');
    }
}
```

---

*Dokumentasi akan dilanjutkan dengan Borrowing, Return, Fine Controllers, dan bagian lainnya.*

Apakah Anda ingin saya melanjutkan dengan Controllers untuk Peminjaman, Pengembalian, Denda, dan Laporan?
