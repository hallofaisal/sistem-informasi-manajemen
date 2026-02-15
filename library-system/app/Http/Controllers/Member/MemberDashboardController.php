<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use App\Models\Fine;
use Illuminate\Http\Request;

class MemberDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $member = Member::where('user_id', $user->id)->first();

        if (!$member) {
            return view('member.no-membership');
        }

        $stats = [
            'current_borrowings' => $member->current_borrow,
            'max_borrow' => $member->max_borrow,
            'total_fines' => $member->unpaidFines()->sum('amount'),
            'books_returned' => Borrowing::where('member_id', $member->id)
                ->where('status', 'returned')
                ->count(),
        ];

        $active_borrowings = Borrowing::with('book')
            ->where('member_id', $member->id)
            ->where('status', 'borrowed')
            ->get();

        $borrowing_history = Borrowing::with('book')
            ->where('member_id', $member->id)
            ->latest()
            ->take(10)
            ->get();

        $unpaid_fines = Fine::with('return.borrowing.book')
            ->where('member_id', $member->id)
            ->where('status', 'unpaid')
            ->get();

        return view('member.dashboard', compact('stats', 'active_borrowings', 'borrowing_history', 'unpaid_fines', 'member'));
    }

    public function books(Request $request)
    {
        $query = Book::with(['category', 'shelf']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        $books = $query->latest()->paginate(12);
        return view('member.books.index', compact('books'));
    }

    public function borrowBook(Book $book)
    {
        $user = auth()->user();
        $member = Member::where('user_id', $user->id)->firstOrFail();

        // Check if member already borrowed this book and hasn't returned it
        $existing = Borrowing::where('member_id', $member->id)
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'borrowed', 'overdue'])
            ->first();

        if ($existing) {
            return back()->with('error', 'Anda sudah meminjam atau meminta peminjaman buku ini.');
        }

        // Check max borrow limit (including pending ones)
        $currentActiveCount = Borrowing::where('member_id', $member->id)
            ->whereIn('status', ['pending', 'borrowed', 'overdue'])
            ->count();

        if ($currentActiveCount >= $member->max_borrow) {
            return back()->with('error', 'Anda telah mencapai batas maksimal peminjaman (' . $member->max_borrow . ' buku).');
        }

        Borrowing::create([
            'member_id' => $member->id,
            'book_id' => $book->id,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Permintaan peminjaman berhasil dikirim. Silakan tunggu konfirmasi petugas.');
    }

    public function profile()
    {
        $user = auth()->user();
        $member = Member::with('user')->where('user_id', $user->id)->firstOrFail();
        
        return view('member.profile', compact('member', 'user'));
    }
}
