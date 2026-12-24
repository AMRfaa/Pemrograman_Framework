<?php

use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LoanController;
use App\Http\Controllers\Member\CatalogController;
use App\Http\Controllers\Member\HistoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Grup rute yang membutuhkan autentikasi
Route::middleware(['auth'])->group(function () {

    // Pengarah umum setelah login (Breeze redirect fallback)
    Route::get('/dashboard', function (Request $request) {
        if ($request->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('member.catalog');
    })->name('dashboard');

    // Profil Pengguna (bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Area Member
    Route::middleware(['role:member'])->group(function () {
        Route::get('/catalog', [CatalogController::class, 'index'])->name('member.catalog');
        Route::get('/catalog/{book}', [CatalogController::class, 'show'])->name('member.catalog.show'); // <-- Tambahkan baris ini
        Route::get('/history', [HistoryController::class, 'index'])->name('member.history');
    });

    // Area Admin
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // CRUD Buku (otomatis mencakup index, create, store, show, edit, update, destroy)
        Route::resource('books', BookController::class);

        // Transaksi Peminjaman & Pengembalian
        Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
        Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
        Route::patch('/loans/{loan}/return', [LoanController::class, 'returnBook'])->name('loans.return');
    });

    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // CRUD Kategori
        Route::resource('categories', CategoryController::class);

        // CRUD Buku
        Route::resource('books', BookController::class);

        // Transaksi Peminjaman & Pengembalian
        Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
        Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
        Route::patch('/loans/{loan}/return', [LoanController::class, 'returnBook'])->name('loans.return');
    });
});

require __DIR__.'/auth.php';
