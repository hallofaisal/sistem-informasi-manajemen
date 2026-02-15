<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_books' => Book::count(),
            'total_members' => Member::count(),
            'total_categories' => Category::count(),
            'total_users' => User::count(),
            'active_borrowings' => Borrowing::where('status', 'borrowed')->count(),
            'overdue_borrowings' => Borrowing::where('status', 'borrowed')
                ->where('due_date', '<', now())
                ->count(),
            'total_fines' => Fine::where('status', 'unpaid')->sum('amount'),
            'books_available' => Book::where('is_available', true)->count(),
        ];

        $recent_borrowings = Borrowing::with(['member.user', 'book'])
            ->latest()
            ->take(5)
            ->get();

        $recent_members = Member::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_borrowings', 'recent_members'));
    }
}
