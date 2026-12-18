<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Halaman Laporan 3 Jenis Join (Inner Join, Left Join, Right Join).
     */
    public function join()
    {
        // 1. INNER JOIN: Transaksi selesai (peminjaman yang sudah ada record pengembalian)
        $innerJoins = DB::table('borrowings')
            ->join('book_returns', 'borrowings.id', '=', 'book_returns.borrowing_id')
            ->join('members', 'borrowings.member_id', '=', 'members.id')
            ->join('books', 'borrowings.book_id', '=', 'books.id')
            ->select(
                'borrowings.id as borrowing_id',
                'members.member_code as member_code',
                'members.name as member_name',
                'books.title as book_title',
                'books.isbn as book_isbn',
                'borrowings.borrow_date as borrow_date',
                'borrowings.due_date as due_date',
                'borrowings.status as borrowing_status',
                'book_returns.return_date as return_date',
                'book_returns.fine as fine',
                'book_returns.notes as return_notes'
            )
            ->orderByDesc('book_returns.return_date')
            ->orderByDesc('borrowings.id')
            ->get();

        // 2. LEFT JOIN: Semua buku beserta riwayat/status peminjamannya
        // Buku yang belum pernah dipinjam tetap tampil dengan kolom peminjaman bernilai NULL
        $leftJoins = DB::table('books')
            ->leftJoin('categories', 'books.category_id', '=', 'categories.id')
            ->leftJoin('borrowings', 'books.id', '=', 'borrowings.book_id')
            ->leftJoin('members', 'borrowings.member_id', '=', 'members.id')
            ->select(
                'books.id as book_id',
                'books.title as book_title',
                'books.author as book_author',
                'books.isbn as book_isbn',
                'books.stock as book_stock',
                'categories.name as category_name',
                'borrowings.id as borrowing_id',
                'borrowings.borrow_date as borrow_date',
                'borrowings.due_date as due_date',
                'borrowings.status as borrowing_status',
                'members.member_code as member_code',
                'members.name as member_name'
            )
            ->orderBy('books.id')
            ->orderByDesc('borrowings.borrow_date')
            ->get();

        // 3. RIGHT JOIN: Wajib rightJoin('members', ...) lalu disambung leftJoin('books', ...)
        // Anggota yang belum pernah meminjam tetap tampil dengan kolom buku/peminjaman bernilai NULL
        $rightJoins = DB::table('borrowings')
            ->rightJoin('members', 'borrowings.member_id', '=', 'members.id')
            ->leftJoin('books', 'borrowings.book_id', '=', 'books.id')
            ->select(
                'members.id as member_id',
                'members.member_code as member_code',
                'members.name as member_name',
                'members.email as member_email',
                'members.phone as member_phone',
                'borrowings.id as borrowing_id',
                'borrowings.borrow_date as borrow_date',
                'borrowings.due_date as due_date',
                'borrowings.status as borrowing_status',
                'books.title as book_title',
                'books.isbn as book_isbn'
            )
            ->orderBy('members.id')
            ->orderByDesc('borrowings.borrow_date')
            ->get();

        return view('reports.join', compact('innerJoins', 'leftJoins', 'rightJoins'));
    }

    /**
     * Alias fallback jika routes/web.php memanggil ReportController@index untuk route('reports.join').
     */
    public function index()
    {
        return $this->join();
    }
}
