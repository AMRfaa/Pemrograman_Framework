<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use App\Services\LoanService;
use Exception;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    protected LoanService $loanService;

    public function __construct(LoanService $loanService)
    {
        $this->loanService = $loanService;
    }

    public function index(Request $request)
    {
        // Mendukung filter status dari tombol tab di Blade
        $loans = Loan::with(['user', 'book'])
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest('loan_date')
            ->paginate(10)
            ->withQueryString();

        // Data untuk form select peminjaman (diurutkan abjad)
        $members = User::where('role', 'member')->orderBy('name')->get();
        $books = Book::where('stock', '>', 0)->orderBy('title')->get();

        return view('admin.loans.index', compact('loans', 'members', 'books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
        ]);

        try {
            $this->loanService->borrow($request->user_id, $request->book_id);
            return redirect()->route('admin.loans.index')->with('success', 'Transaksi peminjaman berhasil dicatat.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function returnBook(Loan $loan)
    {
        try {
            $result = $this->loanService->returnBook($loan->id);
            
            $msg = 'Buku berhasil dikembalikan.';
            if ($result->fine > 0) {
                $msg .= ' Denda keterlambatan: Rp ' . number_format($result->fine, 0, ',', '.');
            }

            return redirect()->route('admin.loans.index')->with('success', $msg);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}