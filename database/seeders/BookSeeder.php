<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['category_id' => 1, 'title' => 'Laskar Pelangi', 'author' => 'Andrea Hirata', 'isbn' => '978-602-001-001-1', 'stock' => 4, 'cover_image' => null],
            ['category_id' => 4, 'title' => 'Belajar Laravel Modern', 'author' => 'Budi Santoso', 'isbn' => '978-602-001-002-2', 'stock' => 2, 'cover_image' => null],
            ['category_id' => 4, 'title' => 'Algoritma & Struktur Data', 'author' => 'Rina Wijaya', 'isbn' => '978-602-001-003-3', 'stock' => 0, 'cover_image' => null],
            ['category_id' => 2, 'title' => 'Kosmos', 'author' => 'Carl Sagan', 'isbn' => '978-602-001-004-4', 'stock' => 3, 'cover_image' => null],
            ['category_id' => 3, 'title' => 'Sejarah Nusantara', 'author' => 'Ahmad Mansur', 'isbn' => '978-602-001-005-5', 'stock' => 5, 'cover_image' => null],
            ['category_id' => 5, 'title' => 'Hujan Bulan Juni', 'author' => 'Sapardi Djoko Damono', 'isbn' => '978-602-001-006-6', 'stock' => 2, 'cover_image' => null],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
