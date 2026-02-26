<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LoanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $book = Book::first();
        if ($book != null && $book->available_copies > 0) {
            Loan::create([
                'book_id' => $book->id,
                'borrower_name' => 'Kolompár Fröccsvíz Hűtőszekrény Jr.',
            ]);
            $book->decrement('available_copies');
        }

        Loan::factory()->count(3)->create();
    }
}
