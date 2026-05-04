<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['user', 'book'])->latest()->get();

        return view('loans.index', compact('loans'));
    }

    public function store(Request $request)
    {
        Loan::create([
            'user_id' => auth()->id(),
            'book_id' => $request->book_id,
            'loan_date' => now()
        ]);

        return back()->with('success', 'Knjiga posuđena.');
    }

    public function return(Loan $loan)
    {
        $loan->update([
            'return_date' => now()
        ]);

        return back()->with('success', 'Knjiga vraćena.');
    }
}