<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book::create([
            'title' => 'The Great Gatsby',
            'author' => 'F. Scott Fitzgerald',
            'available_copies' => 3,
        ]);
        Book::create([
            'title' => 'Vuk',
            'author' => 'Fekete István',
            'available_copies' => 5,
        ]);
        Book::factory()->count(10)->create();
    }
}
