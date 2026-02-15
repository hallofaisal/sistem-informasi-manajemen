<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Fine;
use Illuminate\Http\Request;

class LibrarianDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_books' => Book::count(),
            'books_available' => Book::where('is_available', true)->count(),
            'active_borrowings' => Borrowing::where('status', 'borrowed')->count(),
            'overdue_borrowings' => Borrowing::where('status', 'borrowed')
                ->where('due_date', '<', now())
                ->count(),
            'total_fines' => Fine::where('status', 'unpaid')->sum('amount'),
            'new_borrowings_today' => Borrowing::whereDate('borrow_date', now())->count(),
            'returns_today' => Borrowing::whereDate('return_date', now())->count(),
        ];

        $recent_borrowings = Borrowing::with(['member.user', 'book'])
            ->latest()
            ->take(10)
            ->get();

        $overdue_books = Borrowing::with(['member.user', 'book'])
            ->where('status', 'borrowed')
            ->where('due_date', '<', now())
            ->get();

        return view('librarian.dashboard', compact('stats', 'recent_borrowings', 'overdue_books'));
    }
}
