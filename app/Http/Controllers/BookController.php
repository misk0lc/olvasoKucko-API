<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookController extends Controller
{
       
    //GET /api/books – Listázza az összes könyvet.
     
    public function index()
    {
        return response()->json(Book::all(),200);
    }

    
     
      
    //GET /api/books/{query} – Listázza a query-nek megfelelő íróval vagy címmel rendelkező könyveket!
     
    public function search($query)
    {
        $books = Book::where('title', 'like',"%$query%")->orWhere('author','like',"%$query%")->get();

    }

     
    //POST /api/loans – Új kölcsönzés rögzítése (csak ha van elérhető példány).
     
    public function show(Book $book)
    {
        //
    }

   
    //PUT /api/loans/{id}/return – Kölcsönzés visszavétele (a könyv példányszámát növeli).
    
    public function update(Request $request, Book $book)
    {
        //
    }

    
    //GET /api/loans – Listázza az aktív és lezárt kölcsönzéseket.
    
    public function destroy(Book $book)
    {
        //
    }
}
