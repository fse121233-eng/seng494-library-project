<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['book', 'user'])->latest()->get();
        $books = Book::where('available_copies', '>', 0)->get();

        return view('borrowings.index', compact('borrowings', 'books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'due_date' => 'required|date|after_or_equal:today',
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($book->available_copies < 1) {
            return back()->with('error', 'No copies available for this book.');
        }

        Borrowing::create([
            'book_id' => $book->id,
            'user_id' => Auth::id(),
            'borrowed_at' => now()->toDateString(),
            'due_date' => $request->due_date,
        ]);

        $book->decrement('available_copies');

        return redirect()->route('borrowings.index')->with('success', 'Book borrowed successfully.');
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        if (is_null($borrowing->returned_at)) {
            $borrowing->update([
                'returned_at' => now()->toDateString(),
            ]);

            $borrowing->book->increment('available_copies');
        }

        return redirect()->route('borrowings.index')->with('success', 'Book returned successfully.');
    }
    public function destroy(Borrowing $borrowing)
    {
        if (is_null($borrowing->returned_at)) {
            $borrowing->book->increment('available_copies');
        }
        $borrowing->delete();

        return redirect()->route('borrowings.index')->with('success', 'Borrowing record cancelled.');
    }
}