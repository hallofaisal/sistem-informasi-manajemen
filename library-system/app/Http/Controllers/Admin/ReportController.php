<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Book;
use App\Models\Member;
use App\Models\ReturnBook;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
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

    public function index(Request $request)
    {
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : now()->endOfMonth();

        $stats = [
            'total_borrowings' => Borrowing::whereBetween('borrow_date', [$startDate, $endDate])->count(),
            'total_returns' => Borrowing::whereHas('return', function($q) use ($startDate, $endDate) {
                $q->whereBetween('return_date', [$startDate, $endDate]);
            })->count(),
            'total_fines' => ReturnBook::whereBetween('return_date', [$startDate, $endDate])->sum('total_fine'),
        ];

        $latest_borrowings = Borrowing::with(['member.user', 'book'])
            ->whereBetween('borrow_date', [$startDate, $endDate])
            ->latest()
            ->take(20)
            ->get();

        $prefix = $this->getViewPrefix();
        return view("{$prefix}.reports.index", compact('stats', 'latest_borrowings', 'startDate', 'endDate', 'prefix'));
    }
}
