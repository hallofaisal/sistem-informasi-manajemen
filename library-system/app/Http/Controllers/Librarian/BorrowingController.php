<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    public function index()
    {
        $pending_borrowings = Borrowing::with(['member.user', 'book.category'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        $active_borrowings = Borrowing::with(['member.user', 'book.category'])
            ->where('status', 'borrowed')
            ->latest()
            ->get();

        return view('librarian.borrowings.index', compact('pending_borrowings', 'active_borrowings'));
    }

    public function approve(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Status peminjaman tidak valid.');
        }

        // Check stock before approving
        if ($borrowing->book->available <= 0) {
            return back()->with('error', 'Stok buku sedang kosong, tidak dapat menyetujui peminjaman.');
        }

        $borrowing->update([
            'librarian_id' => auth()->id(),
            'borrow_date' => now(),
            'due_date' => now()->addDays(7), // Default 7 hari pinjam
            'status' => 'borrowed',
        ]);

        $borrowing->member->increaseBorrowCount();
        $borrowing->book->decreaseStock();

        return back()->with('success', 'Peminjaman buku berhasil disetujui.');
    }

    public function reject(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Hanya permintaan pending yang dapat ditolak.');
        }

        $borrowing->update([
            'status' => 'rejected',
            'notes' => 'Permintaan ditolak oleh petugas pada ' . now()->format('d/m/Y H:i'),
        ]);

        return back()->with('success', 'Permintaan peminjaman telah ditolak.');
    }
}
