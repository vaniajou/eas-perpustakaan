<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    /**
     * Daftar peminjaman + pencarian + filter status + pagination (3 data per halaman).
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $borrowings = Borrowing::with(['member', 'book'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('member', function ($m) use ($search) {
                        $m->where('name', 'like', "%{$search}%")
                            ->orWhere('member_code', 'like', "%{$search}%");
                    })->orWhereHas('book', function ($b) use ($search) {
                        $b->where('title', 'like', "%{$search}%");
                    });
                });
            })
            ->when(in_array($status, ['dipinjam', 'dikembalikan'], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest('id')
            ->paginate(3)
            ->withQueryString();

        return view('borrowings.index', compact('borrowings', 'search', 'status'));
    }

    /**
     * Form tambah peminjaman.
     */
    public function create()
    {
        $members = Member::orderBy('name')->get();
        $books = Book::orderBy('title')->get();

        return view('borrowings.create', compact('members', 'books'));
    }

    /**
     * Simpan peminjaman: cek stok > 0, status otomatis 'dipinjam', lalu stok buku dikurangi 1.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'book_id' => ['required', 'exists:books,id'],
            'borrow_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:borrow_date'],
        ], $this->messages(), $this->attributes());

        DB::transaction(function () use ($validated) {
            // Kunci baris buku agar stok tidak bentrok jika ada 2 transaksi bersamaan
            $book = Book::lockForUpdate()->findOrFail($validated['book_id']);

            // Cek stock > 0
            if ($book->stock <= 0) {
                throw ValidationException::withMessages([
                    'book_id' => "Stok buku \"{$book->title}\" habis (stok 0), peminjaman tidak bisa diproses.",
                ]);
            }

            Borrowing::create([
                'member_id' => $validated['member_id'],
                'book_id' => $validated['book_id'],
                'borrow_date' => $validated['borrow_date'],
                'due_date' => $validated['due_date'],
                'status' => 'dipinjam',
            ]);

            $book->decrement('stock');
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Peminjaman berhasil disimpan. Stok buku berkurang 1.');
    }

    /**
     * Detail peminjaman.
     */
    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['member', 'book', 'bookReturn']);

        return view('borrowings.show', compact('borrowing'));
    }

    /**
     * Form edit: hanya untuk status 'dipinjam'.
     */
    public function edit(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'dipinjam') {
            return redirect()->route('borrowings.index')
                ->with('error', 'Peminjaman yang sudah dikembalikan tidak bisa diedit.');
        }

        $borrowing->load(['member', 'book']);

        return view('borrowings.edit', compact('borrowing'));
    }

    /**
     * Update: hanya memvalidasi & menyimpan due_date (anggota, buku, tgl pinjam, status dikunci).
     */
    public function update(Request $request, Borrowing $borrowing)
    {
        if ($borrowing->status !== 'dipinjam') {
            return redirect()->route('borrowings.index')
                ->with('error', 'Peminjaman yang sudah dikembalikan tidak bisa diedit.');
        }

        // borrow_date diambil dari database (bukan dari input user) sebagai acuan after_or_equal
        $request->merge(['borrow_date' => $borrowing->borrow_date->toDateString()]);

        $validated = $request->validate([
            'due_date' => ['required', 'date', 'after_or_equal:borrow_date'],
        ], $this->messages(), $this->attributes());

        // Tanpa $request->all(): hanya due_date yang disimpan
        $borrowing->update([
            'due_date' => $validated['due_date'],
        ]);

        return redirect()->route('borrowings.index')
            ->with('success', 'Jatuh tempo peminjaman berhasil diperbarui.');
    }

    /**
     * Hapus: hanya untuk status 'dipinjam', stok buku dikembalikan +1.
     */
    public function destroy(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'dipinjam') {
            return redirect()->route('borrowings.index')
                ->with('error', 'Peminjaman yang sudah dikembalikan tidak bisa dihapus.');
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing->book()->increment('stock');
            $borrowing->delete();
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Peminjaman berhasil dihapus. Stok buku dikembalikan.');
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     */
    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'exists' => ':attribute yang dipilih tidak valid.',
            'date' => ':attribute harus berupa tanggal yang valid.',
            'due_date.after_or_equal' => 'Tanggal jatuh tempo tidak boleh sebelum tanggal pinjam.',
        ];
    }

    private function attributes(): array
    {
        return [
            'member_id' => 'Anggota',
            'book_id' => 'Buku',
            'borrow_date' => 'Tanggal pinjam',
            'due_date' => 'Tanggal jatuh tempo',
        ];
    }
}
