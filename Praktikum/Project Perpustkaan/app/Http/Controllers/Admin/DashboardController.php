<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCategories = Category::count();
        $totalBooks      = Book::count();
        $totalStock      = Book::sum('stock');
        $totalMembers    = User::where('role', 'member')->count();
        $activeLoans     = Loan::where('status', 'dipinjam')->count();
        $overdueLoans    = Loan::where('status', 'dipinjam')
            ->where('due_date', '<', Carbon::today())
            ->count();

        // Mengambil 5 transaksi peminjaman terbaru untuk ditampilkan di tabel ringkasan dashboard
        $recentLoans = Loan::with(['user', 'book'])
            ->latest('loan_date')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalCategories',
            'totalBooks',
            'totalStock',
            'totalMembers',
            'activeLoans',
            'overdueLoans',
            'recentLoans'
        ));
    }
}

