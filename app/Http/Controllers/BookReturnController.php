<?php

namespace App\Http\Controllers;

use App\Models\BookReturn;
use App\Models\Borrowing;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookReturnController extends Controller
{
    /**
     * Menampilkan daftar riwayat pengembalian buku.
     */
    public function index()
    {
        $bookReturns = BookReturn::with(['borrowing.member', 'borrowing.book'])
            ->latest('return_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $activeBorrowingsCount = Borrowing::where('status', 'dipinjam')->count();
        $totalFine = BookReturn::sum('fine');

        return view('book-returns.index', compact(
            'bookReturns',
            'activeBorrowingsCount',
            'totalFine'
        ));
    }

    /**
     * Menampilkan form tambah pengembalian.
     * Hanya mengambil peminjaman dengan status 'dipinjam'.
     */
    public function create()
    {
        $activeBorrowings = Borrowing::with(['member', 'book'])
            ->where('status', 'dipinjam')
            ->doesntHave('bookReturn')
            ->orderBy('due_date', 'asc')
            ->get();

        return view('book-returns.create', compact('activeBorrowings'));
    }

    /**
     * Menyimpan data pengembalian, menghitung denda Carbon 3,
     * mengubah status peminjaman menjadi 'dikembalikan', dan menambah stok buku (+1).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'borrowing_id' => ['required', 'integer', 'exists:borrowings,id', 'unique:book_returns,borrowing_id'],
            'return_date'  => ['required', 'date'],
            'notes'        => ['nullable', 'string', 'max:1000'],
        ]);

        $borrowingCheck = Borrowing::findOrFail($validated['borrowing_id']);

        if ($borrowingCheck->status !== 'dipinjam') {
            return back()
                ->withErrors(['borrowing_id' => 'Peminjaman ini sudah berstatus dikembalikan.'])
                ->withInput();
        }

        $return = Carbon::parse($validated['return_date']);
        $borrowDate = Carbon::parse($borrowingCheck->borrow_date);

        if ($return->copy()->startOfDay()->lt($borrowDate->copy()->startOfDay())) {
            return back()
                ->withErrors(['return_date' => 'Tanggal pengembalian tidak boleh lebih awal dari tanggal peminjaman (' . $borrowDate->format('d/m/Y') . ').'])
                ->withInput();
        }

        $fine = 0;

        DB::transaction(function () use ($validated, $return, &$fine) {
            $borrowing = Borrowing::with('book')
                ->lockForUpdate()
                ->findOrFail($validated['borrowing_id']);

            if ($borrowing->status !== 'dipinjam' || $borrowing->bookReturn()->exists()) {
                abort(422, 'Transaksi peminjaman sudah pernah dikembalikan.');
            }

            $due = Carbon::parse($borrowing->due_date);

            // Rumus denda aman Carbon 3 (Rp 2.000 / hari keterlambatan)
            $fine = $return->copy()->startOfDay()->gt($due->copy()->startOfDay())
                ? (int) $due->copy()->startOfDay()->diffInDays($return->copy()->startOfDay()) * 2000
                : 0;

            BookReturn::create([
                'borrowing_id' => $borrowing->id,
                'return_date'  => $return->toDateString(),
                'fine'         => $fine,
                'notes'        => $validated['notes'] ?? null,
            ]);

            $borrowing->update([
                'status' => 'dikembalikan',
            ]);

            if ($borrowing->book) {
                $borrowing->book->increment('stock');
            }
        });

        return redirect()
            ->route('book-returns.index')
            ->with('success', 'Pengembalian buku berhasil diproses. Total denda: Rp ' . number_format($fine, 0, ',', '.'));
    }

    /**
     * Menampilkan detail satu transaksi pengembalian.
     */
    public function show(BookReturn $bookReturn)
    {
        $bookReturn->load(['borrowing.member', 'borrowing.book.category']);

        return view('book-returns.show', compact('bookReturn'));
    }

    /**
     * Menampilkan form edit pengembalian (mengunci peminjaman, hanya edit tanggal kembali & catatan).
     */
    public function edit(BookReturn $bookReturn)
    {
        $bookReturn->load(['borrowing.member', 'borrowing.book']);

        return view('book-returns.edit', compact('bookReturn'));
    }

    /**
     * Memperbarui tanggal kembali / catatan dan menghitung ulang denda Carbon 3.
     */
    public function update(Request $request, BookReturn $bookReturn)
    {
        $validated = $request->validate([
            'return_date' => ['required', 'date'],
            'notes'       => ['nullable', 'string', 'max:1000'],
        ]);

        $bookReturn->load('borrowing');
        $borrowing = $bookReturn->borrowing;

        $return = Carbon::parse($validated['return_date']);
        $borrowDate = Carbon::parse($borrowing->borrow_date);

        if ($return->copy()->startOfDay()->lt($borrowDate->copy()->startOfDay())) {
            return back()
                ->withErrors(['return_date' => 'Tanggal pengembalian tidak boleh lebih awal dari tanggal peminjaman (' . $borrowDate->format('d/m/Y') . ').'])
                ->withInput();
        }

        $due = Carbon::parse($borrowing->due_date);

        // Hitung ulang denda dengan rumus aman Carbon 3
        $fine = $return->copy()->startOfDay()->gt($due->copy()->startOfDay())
            ? (int) $due->copy()->startOfDay()->diffInDays($return->copy()->startOfDay()) * 2000
            : 0;

        $bookReturn->update([
            'return_date' => $return->toDateString(),
            'fine'        => $fine,
            'notes'       => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('book-returns.index')
            ->with('success', 'Data pengembalian berhasil diperbarui. Denda terbaru: Rp ' . number_format($fine, 0, ',', '.'));
    }

    /**
     * Menghapus data pengembalian dan mengembalikan status peminjaman ke 'dipinjam' serta stok buku (-1).
     */
    public function destroy(BookReturn $bookReturn)
    {
        DB::transaction(function () use ($bookReturn) {
            $borrowing = $bookReturn->borrowing()->with('book')->lockForUpdate()->first();

            $bookReturn->delete();

            if ($borrowing) {
                $borrowing->update([
                    'status' => 'dipinjam',
                ]);

                if ($borrowing->book && $borrowing->book->stock > 0) {
                    $borrowing->book->decrement('stock');
                }
            }
        });

        return redirect()
            ->route('book-returns.index')
            ->with('success', 'Data pengembalian dihapus. Status peminjaman dikembalikan menjadi dipinjam.');
    }
}
