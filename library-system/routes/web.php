<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Librarian\LibrarianDashboardController;
use App\Http\Controllers\Member\MemberDashboardController;
use App\Http\Controllers\Admin\BookController;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

// Redirect /home based on user role
Route::get('/home', function() {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif (auth()->user()->isLibrarian()) {
        return redirect()->route('librarian.dashboard');
    } else {
        return redirect()->route('member.dashboard');
    }
})->middleware('auth')->name('home');

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function() {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('books', BookController::class);
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('members', App\Http\Controllers\Admin\MemberController::class);
    Route::get('/reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
});

// Librarian Routes
Route::middleware(['auth', 'librarian'])->prefix('librarian')->name('librarian.')->group(function() {
    Route::get('/dashboard', [LibrarianDashboardController::class, 'index'])->name('dashboard');
    Route::resource('books', BookController::class);
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('members', App\Http\Controllers\Admin\MemberController::class);
    Route::get('/reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    
    // Borrowing Management
    Route::get('/borrowings', [App\Http\Controllers\Librarian\BorrowingController::class, 'index'])->name('borrowings.index');
    Route::post('/borrowings/{borrowing}/approve', [App\Http\Controllers\Librarian\BorrowingController::class, 'approve'])->name('borrowings.approve');
    Route::post('/borrowings/{borrowing}/reject', [App\Http\Controllers\Librarian\BorrowingController::class, 'reject'])->name('borrowings.reject');
});

// Member Routes
Route::middleware(['auth', 'member'])->prefix('member')->name('member.')->group(function() {
    Route::get('/dashboard', [MemberDashboardController::class, 'index'])->name('dashboard');
    Route::get('/books', [MemberDashboardController::class, 'books'])->name('books.index');
    Route::post('/books/{book}/borrow', [MemberDashboardController::class, 'borrowBook'])->name('books.borrow');
    Route::get('/profile', [MemberDashboardController::class, 'profile'])->name('profile');
});
