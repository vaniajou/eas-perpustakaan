<?php

namespace Database\Seeders;

use App\Models\BookReturn;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class BookReturnSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now('Asia/Jakarta');

        $returns = [
            ['borrowing_id' => 1, 'return_date' => $now->copy()->subDays(19)->toDateString(), 'fine' => 0, 'notes' => 'Dikembalikan tepat waktu'],
            ['borrowing_id' => 2, 'return_date' => $now->copy()->subDays(11)->toDateString(), 'fine' => 4000, 'notes' => 'Terlambat 2 hari'],
            ['borrowing_id' => 3, 'return_date' => $now->copy()->subDays(11)->toDateString(), 'fine' => 0, 'notes' => 'Kondisi baik'],
            ['borrowing_id' => 4, 'return_date' => $now->copy()->subDays(5)->toDateString(), 'fine' => 6000, 'notes' => 'Terlambat 3 hari'],
            ['borrowing_id' => 5, 'return_date' => $now->copy()->subDays(6)->toDateString(), 'fine' => 0, 'notes' => 'Tepat waktu'],
        ];

        foreach ($returns as $ret) {
            BookReturn::create($ret);
        }
    }
}
