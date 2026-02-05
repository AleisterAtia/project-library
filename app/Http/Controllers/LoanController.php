<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    public function store(Request $request, $bookId)
    {
        // 1. VALIDASI INPUT DURASI
        $request->validate([
            'duration' => 'required|integer|in:3,7,14',
        ]);

        $book = Book::findOrFail($bookId);

        if ($book->stock < 1) {
            return back()->with('error', 'Maaf, stok buku ini sedang habis.');
        }

        $existingLoan = Loan::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->where('status', 'borrowed')
            ->exists();

        if ($existingLoan) {
            return back()->with('error', 'Anda masih meminjam buku ini.');
        }

        DB::transaction(function () use ($book, $request) {
            $book->decrement('stock');

            Loan::create([
                'user_id' => Auth::id(),
                'book_id' => $book->id,
                'borrow_date' => Carbon::now(),
                
                
                'return_date' => Carbon::now()->addDays((int) $request->duration), 
                
                'status' => 'borrowed',
            ]);
        });

        return redirect()->route('dashboard')->with('success', 'Berhasil! Buku harus kembali dalam ' . $request->duration . ' hari.');
    }
}
