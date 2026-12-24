<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $loans = Loan::with('book')
            ->where('user_id', $request->user()->id)
            ->latest('loan_date')
            ->paginate(10);

        return view('member.history', compact('loans'));
    }
}