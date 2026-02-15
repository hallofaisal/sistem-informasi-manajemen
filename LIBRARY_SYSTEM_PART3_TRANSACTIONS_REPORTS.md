# Sistem Informasi Manajemen Perpustakaan - Part 3
## Transaction Controllers, Reports, Routes & Seeders

---

## Transaction Controllers

### 1. Borrowing Controller

File: `app/Http/Controllers/BorrowingController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Member;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $query = Borrowing::with(['member.user', 'book', 'librarian']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('search')) {
            $query->whereHas('member.user', function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%");
            })->orWhereHas('book', function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%");
            })->orWhere('borrow_code', 'like', "%{$request->search}%");
        }

        $borrowings = $query->latest()->paginate(15);

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $members = Member::with('user')->active()->get();
        $books = Book::available()->with(['category', 'shelf'])->get();

        return view('borrowings.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
            'borrow_date' => 'required|date',
            'due_date' => 'required|date|after:borrow_date',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            // Check if member can borrow
            $member = Member::findOrFail($validated['member_id']);

            if (!$member->can_borrow) {
                return back()->with('error', 'Anggota tidak dapat meminjam buku. Periksa status, denda, atau kuota pinjaman.');
            }

            // Check if book is available
            $book = Book::findOrFail($validated['book_id']);

            if (!$book->is_available || $book->available <= 0) {
                return back()->with('error', 'Buku tidak tersedia untuk dipinjam.');
            }

            // Create borrowing
            $borrowing = Borrowing::create([
                'borrow_code' => 'BRW' . date('Ymd') . rand(1000, 9999),
                'member_id' => $validated['member_id'],
                'book_id' => $validated['book_id'],
                'librarian_id' => auth()->id(),
                'borrow_date' => $validated['borrow_date'],
                'due_date' => $validated['due_date'],
                'status' => 'borrowed',
                'notes' => $validated['notes'] ?? null,
            ]);

            // Update book stock
            $book->decreaseStock();

            // Update member borrow count
            $member->increaseBorrowCount();

            DB::commit();

            return redirect()->route('borrowings.show', $borrowing)
                ->with('success', 'Peminjaman berhasil dicatat');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['member.user', 'book.category', 'book.shelf', 'librarian', 'return']);
        return view('borrowings.show', compact('borrowing'));
    }

    public function overdue()
    {
        $overdueBooks = Borrowing::overdue()
            ->with(['member.user', 'book', 'librarian'])
            ->paginate(15);

        return view('borrowings.overdue', compact('overdueBooks'));
    }
}
```

### 2. Return Controller

File: `app/Http/Controllers/ReturnController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\ReturnBook;
use App\Models\Fine;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $query = ReturnBook::with(['borrowing.member.user', 'borrowing.book', 'librarian']);

        if ($request->has('search')) {
            $query->whereHas('borrowing', function ($q) use ($request) {
                $q->whereHas('member.user', function ($q2) use ($request) {
                    $q2->where('name', 'like', "%{$request->search}%");
                })->orWhereHas('book', function ($q2) use ($request) {
                    $q2->where('title', 'like', "%{$request->search}%");
                })->orWhere('borrow_code', 'like', "%{$request->search}%");
            });
        }

        $returns = $query->latest()->paginate(15);

        return view('returns.index', compact('returns'));
    }

    public function create()
    {
        $activeBorrowings = Borrowing::borrowed()
            ->with(['member.user', 'book'])
            ->get();

        return view('returns.create', compact('activeBorrowings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'borrowing_id' => 'required|exists:borrowings,id',
            'return_date' => 'required|date',
            'book_condition' => 'required|in:good,damaged,lost',
            'damage_fine' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $borrowing = Borrowing::findOrFail($validated['borrowing_id']);

            if ($borrowing->status !== 'borrowed') {
                return back()->with('error', 'Peminjaman sudah dikembalikan.');
            }

            // Calculate days late
            $returnDate = \Carbon\Carbon::parse($validated['return_date']);
            $dueDate = \Carbon\Carbon::parse($borrowing->due_date);
            $daysLate = $returnDate->greaterThan($dueDate) ? $returnDate->diffInDays($dueDate) : 0;

            // Get fine per day from settings
            $finePerDay = Setting::get('fine_per_day', 1000);

            // Create return record
            $return = ReturnBook::create([
                'borrowing_id' => $borrowing->id,
                'librarian_id' => auth()->id(),
                'return_date' => $validated['return_date'],
                'days_late' => $daysLate,
                'book_condition' => $validated['book_condition'],
                'damage_fine' => $validated['damage_fine'] ?? 0,
                'notes' => $validated['notes'] ?? null,
            ]);

            // Calculate fine
            $return->calculateFine($finePerDay);

            // Update borrowing status
            $borrowing->update([
                'return_date' => $validated['return_date'],
                'status' => $daysLate > 0 ? 'overdue' : 'returned',
            ]);

            // Update book stock
            $borrowing->book->increaseStock();

            // Update member borrow count
            $borrowing->member->decreaseBorrowCount();

            // Create fine record if there's any fine
            if ($return->total_fine > 0) {
                Fine::create([
                    'member_id' => $borrowing->member_id,
                    'return_id' => $return->id,
                    'amount' => $return->total_fine,
                    'status' => 'unpaid',
                    'reason' => $daysLate > 0
                        ? "Keterlambatan {$daysLate} hari"
                        : "Kondisi buku: {$validated['book_condition']}",
                ]);

                // Update member total fines
                $borrowing->member->increment('total_fines', $return->total_fine);
            }

            DB::commit();

            return redirect()->route('returns.show', $return)
                ->with('success', 'Pengembalian berhasil dicatat');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(ReturnBook $return)
    {
        $return->load(['borrowing.member.user', 'borrowing.book', 'librarian', 'fine']);
        return view('returns.show', compact('return'));
    }
}
```

### 3. Fine Controller

File: `app/Http/Controllers/FineController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Fine;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FineController extends Controller
{
    public function index(Request $request)
    {
        $query = Fine::with(['member.user', 'return.borrowing.book']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('search')) {
            $query->whereHas('member.user', function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%");
            });
        }

        $fines = $query->latest()->paginate(15);
        $totalUnpaid = Fine::unpaid()->sum('amount');

        return view('fines.index', compact('fines', 'totalUnpaid'));
    }

    public function show(Fine $fine)
    {
        $fine->load(['member.user', 'return.borrowing.book', 'return.librarian']);
        return view('fines.show', compact('fine'));
    }

    public function pay(Request $request, Fine $fine)
    {
        if ($fine->status !== 'unpaid') {
            return back()->with('error', 'Denda sudah dibayar atau dibebaskan.');
        }

        DB::beginTransaction();

        try {
            $fine->markAsPaid();

            // Update member total fines
            $fine->member->decrement('total_fines', $fine->amount);

            DB::commit();

            return back()->with('success', 'Pembayaran denda berhasil dicatat');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function waive(Request $request, Fine $fine)
    {
        if ($fine->status !== 'unpaid') {
            return back()->with('error', 'Denda sudah dibayar atau dibebaskan.');
        }

        DB::beginTransaction();

        try {
            $fine->waive();

            // Update member total fines
            $fine->member->decrement('total_fines', $fine->amount);

            DB::commit();

            return back()->with('success', 'Denda berhasil dibebaskan');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
```

### 4. Report Controller

File: `app/Http/Controllers/ReportController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
use App\Models\Fine;
use Illuminate\Http\Request;
use PDF;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    // Laporan Buku Dipinjam
    public function borrowedBooks(Request $request)
    {
        $query = Borrowing::with(['member.user', 'book', 'librarian']);

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('borrow_date', [$request->start_date, $request->end_date]);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $borrowings = $query->latest()->get();

        if ($request->has('export') && $request->export === 'pdf') {
            $pdf = PDF::loadView('reports.pdf.borrowed-books', compact('borrowings'));
            return $pdf->download('laporan-buku-dipinjam.pdf');
        }

        return view('reports.borrowed-books', compact('borrowings'));
    }

    // Laporan Buku Terlambat
    public function overdueBooks()
    {
        $overdueBooks = Borrowing::overdue()
            ->with(['member.user', 'book', 'librarian'])
            ->get();

        if (request()->has('export') && request()->export === 'pdf') {
            $pdf = PDF::loadView('reports.pdf.overdue-books', compact('overdueBooks'));
            return $pdf->download('laporan-buku-terlambat.pdf');
        }

        return view('reports.overdue-books', compact('overdueBooks'));
    }

    // Laporan Denda
    public function fines(Request $request)
    {
        $query = Fine::with(['member.user', 'return.borrowing.book']);

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $fines = $query->latest()->get();
        $totalFines = $fines->sum('amount');
        $paidFines = $fines->where('status', 'paid')->sum('amount');
        $unpaidFines = $fines->where('status', 'unpaid')->sum('amount');

        if ($request->has('export') && $request->export === 'pdf') {
            $pdf = PDF::loadView('reports.pdf.fines', compact('fines', 'totalFines', 'paidFines', 'unpaidFines'));
            return $pdf->download('laporan-denda.pdf');
        }

        return view('reports.fines', compact('fines', 'totalFines', 'paidFines', 'unpaidFines'));
    }

    // Laporan Anggota Aktif & Tidak Aktif
    public function members()
    {
        $activeMembers = Member::active()->with('user')->get();
        $inactiveMembers = Member::where('status', '!=', 'active')->with('user')->get();
        $expiredMembers = Member::where('expired_date', '<', now())->with('user')->get();

        if (request()->has('export') && request()->export === 'pdf') {
            $pdf = PDF::loadView('reports.pdf.members', compact('activeMembers', 'inactiveMembers', 'expiredMembers'));
            return $pdf->download('laporan-anggota.pdf');
        }

        return view('reports.members', compact('activeMembers', 'inactiveMembers', 'expiredMembers'));
    }

    // Laporan Stok Buku
    public function bookStock()
    {
        $books = Book::with(['category', 'shelf'])
            ->withCount('activeBorrowings')
            ->get();

        $lowStockBooks = $books->where('available', '<=', 2);
        $outOfStockBooks = $books->where('available', 0);

        if (request()->has('export') && request()->export === 'pdf') {
            $pdf = PDF::loadView('reports.pdf.book-stock', compact('books', 'lowStockBooks', 'outOfStockBooks'));
            return $pdf->download('laporan-stok-buku.pdf');
        }

        return view('reports.book-stock', compact('books', 'lowStockBooks', 'outOfStockBooks'));
    }

    // Laporan Buku Populer
    public function popularBooks()
    {
        $books = Book::withCount('borrowings')
            ->with('category')
            ->orderBy('borrowings_count', 'desc')
            ->take(20)
            ->get();

        if (request()->has('export') && request()->export === 'pdf') {
            $pdf = PDF::loadView('reports.pdf.popular-books', compact('books'));
            return $pdf->download('laporan-buku-populer.pdf');
        }

        return view('reports.popular-books', compact('books'));
    }
}
```

### 5. Setting Controller

File: `app/Http/Controllers/SettingController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->groupBy(function ($item) {
            return explode('.', $item->key)[0];
        });

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        foreach ($request->except('_token', '_method') as $key => $value) {
            $setting = Setting::where('key', $key)->first();

            if ($setting) {
                $setting->update(['value' => $value]);
            }
        }

        return back()->with('success', 'Pengaturan berhasil disimpan');
    }
}
```

### 6. User Management Controller

File: `app/Http/Controllers/UserController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->has('role')) {
            $query->where('role', $request->role);
        }

        if ($request->has('search')) {
            $query->where('name', 'like', "%{$request->search}%")
                ->orWhere('email', 'like', "%{$request->search}%");
        }

        $users = $query->paginate(15);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:admin,librarian,member',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = $request->has('is_active');

        User::create($validated);

        return redirect()->route('users.index')
            ->with('success', 'User berhasil ditambahkan');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
            'role' => 'required|in:admin,librarian,member',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_active'] = $request->has('is_active');

        $user->update($validated);

        return redirect()->route('users.index')
            ->with('success', 'User berhasil diupdate');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus user yang sedang login');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User berhasil dihapus');
    }
}
```

---

## Routes

File: `routes/web.php`

```php
<?php

use App\Http\Controllers\{
    DashboardController,
    BookController,
    CategoryController,
    ShelfController,
    MemberController,
    BorrowingController,
    ReturnController,
    FineController,
    ReportController,
    UserController,
    SettingController,
};
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Auth Routes
Auth::routes();

// Public Routes
Route::get('/', function () {
    return redirect()->route('login');
});

// Authenticated Routes
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin & Librarian Routes
    Route::middleware(['librarian'])->group(function () {

        // Books
        Route::resource('books', BookController::class);
        Route::get('books/{book}/qrcode', [BookController::class, 'downloadQRCode'])->name('books.qrcode');

        // Categories
        Route::resource('categories', CategoryController::class)->except(['show']);

        // Shelves
        Route::resource('shelves', ShelfController::class)->except(['show']);

        // Members
        Route::resource('members', MemberController::class);

        // Borrowings
        Route::resource('borrowings', BorrowingController::class)->except(['edit', 'update', 'destroy']);
        Route::get('borrowings/overdue', [BorrowingController::class, 'overdue'])->name('borrowings.overdue');

        // Returns
        Route::resource('returns', ReturnController::class)->only(['index', 'create', 'store', 'show']);

        // Fines
        Route::get('fines', [FineController::class, 'index'])->name('fines.index');
        Route::get('fines/{fine}', [FineController::class, 'show'])->name('fines.show');
        Route::post('fines/{fine}/pay', [FineController::class, 'pay'])->name('fines.pay');
        Route::post('fines/{fine}/waive', [FineController::class, 'waive'])->name('fines.waive');

        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/borrowed-books', [ReportController::class, 'borrowedBooks'])->name('borrowed-books');
            Route::get('/overdue-books', [ReportController::class, 'overdueBooks'])->name('overdue-books');
            Route::get('/fines', [ReportController::class, 'fines'])->name('fines');
            Route::get('/members', [ReportController::class, 'members'])->name('members');
            Route::get('/book-stock', [ReportController::class, 'bookStock'])->name('book-stock');
            Route::get('/popular-books', [ReportController::class, 'popularBooks'])->name('popular-books');
        });
    });

    // Admin Only Routes
    Route::middleware(['admin'])->group(function () {

        // User Management
        Route::resource('users', UserController::class);

        // Settings
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    });

    // Member Routes
    Route::middleware(['member'])->group(function () {
        Route::get('/catalog', [BookController::class, 'index'])->name('catalog');
        Route::get('/my-borrowings', [BorrowingController::class, 'myBorrowings'])->name('my-borrowings');
    });
});
```

---

*Dokumentasi akan dilanjutkan dengan Seeders, Factories, dan Views di bagian selanjutnya.*

Saya akan membuat file terakhir yang berisi Seeders, Factories, dan contoh Views. Lanjutkan?
