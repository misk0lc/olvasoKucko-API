<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        return response()->json(Loan::with('book')->get(),200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "book_id" => "required|exists:books,id",
            "borrower_name" => "required|string",
            // "borrowed_at" => "required|date",
            // "returned_at" => "nullable|date|after_or_equal:borrowed_at"
        ]);
        $book = Book::findOrFail($validated['book_id']);
        if($book->available_copies < 1){
            return response()->json(["message" => "Nincs elérhető példány."],400);
        }
        $loan = Loan::create($validated);
        $book->decrement('available_copies');
        return response()->json($loan,201);
        
    }

    public function update($id)
    {
        $loan = Loan::find($id);
        if ($loan->returned_at != null ) {
            return response()->json(["message" => "A kölcsönzés már vissza lett adva."], 400);
        }
        $loan->update(["returned_at" => now()]);
        $loan->book->increment('available_copies');
        return response()->json(["message" => "A kölcsönzés sikeresen vissza lett adva."], 200);
    }
}
