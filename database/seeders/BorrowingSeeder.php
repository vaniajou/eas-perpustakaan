<?php

namespace Database\Seeders;

use App\Models\Borrowing;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now('Asia/Jakarta');

        $borrowings = [
            ['member_id' => 1, 'book_id' => 1, 'borrow_date' => $now->copy()->subDays(25)->toDateString(), 'due_date' => $now->copy()->subDays(18)->toDateString(), 'status' => 'dikembalikan'],
            ['member_id' => 2, 'book_id' => 2, 'borrow_date' => $now->copy()->subDays(20)->toDateString(), 'due_date' => $now->copy()->subDays(13)->toDateString(), 'status' => 'dikembalikan'],
            ['member_id' => 3, 'book_id' => 4, 'borrow_date' => $now->copy()->subDays(18)->toDateString(), 'due_date' => $now->copy()->subDays(11)->toDateString(), 'status' => 'dikembalikan'],
            ['member_id' => 4, 'book_id' => 1, 'borrow_date' => $now->copy()->subDays(15)->toDateString(), 'due_date' => $now->copy()->subDays(8)->toDateString(), 'status' => 'dikembalikan'],
            ['member_id' => 1, 'book_id' => 4, 'borrow_date' => $now->copy()->subDays(12)->toDateString(), 'due_date' => $now->copy()->subDays(5)->toDateString(), 'status' => 'dikembalikan'],
            ['member_id' => 2, 'book_id' => 2, 'borrow_date' => $now->copy()->subDays(10)->toDateString(), 'due_date' => $now->copy()->subDays(3)->toDateString(), 'status' => 'dipinjam'],
            ['member_id' => 3, 'book_id' => 3, 'borrow_date' => $now->copy()->subDays(1)->toDateString(), 'due_date' => $now->copy()->addDays(6)->toDateString(), 'status' => 'dipinjam'],
        ];

        foreach ($borrowings as $item) {
            Borrowing::create($item);
        }
    }
}
