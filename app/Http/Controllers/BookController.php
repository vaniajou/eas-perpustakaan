<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    // Menampilkan daftar buku, pencarian, dan pagination
    public function index(Request $request)
    {
        $search = $request->query('search');

        $books = Book::with('category')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('author', 'like', "%{$search}%")
                      ->orWhere('isbn', 'like', "%{$search}%")
                      ->orWhereHas('category', function ($category) use ($search) {
                          $category->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->orderBy('title')
            ->paginate(3)
            ->withQueryString();

        return view('books.index', compact('books', 'search'));
    }

    // Menampilkan form tambah buku
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('books.create', compact('categories'));
    }

    // Menyimpan buku baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'max:255', 'unique:books,isbn'],
            'stock' => ['required', 'integer', 'min:0'],
            'cover_image' => ['nullable', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('covers', 'public');
        }

        Book::create($validated);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    // Menampilkan detail buku
    public function show(string $id)
    {
        $book = Book::with('category')->findOrFail($id);

        return view('books.show', compact('book'));
    }

    // Menampilkan form edit buku
    public function edit(string $id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::orderBy('name')->get();

        return view('books.edit', compact('book', 'categories'));
    }

    // Memperbarui data buku dan cover
    public function update(Request $request, string $id)
    {
        $book = Book::findOrFail($id);

        $validated = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => [
                'required',
                'string',
                'max:255',
                Rule::unique('books', 'isbn')->ignore($book->id),
            ],
            'stock' => ['required', 'integer', 'min:0'],
            'cover_image' => ['nullable', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        // Jika ada cover baru, simpan dan hapus cover lama
        if ($request->hasFile('cover_image')) {
            $newCover = $request->file('cover_image')
                ->store('covers', 'public');

            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }

            $validated['cover_image'] = $newCover;
        } else {
            unset($validated['cover_image']);
        }

        $book->update($validated);

        return redirect()->route('books.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    // Menghapus data buku
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);

        // Buku tidak boleh dihapus jika memiliki riwayat peminjaman
        if ($book->borrowings()->exists()) {
            return redirect()->route('books.index')
                ->with('error', 'Buku tidak dapat dihapus karena memiliki riwayat peminjaman.');
        }

        // Hapus file cover jika tersedia
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }

    // Menghapus cover tanpa menghapus data buku
    public function destroyCover(Book $book)
    {
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);

            $book->update([
                'cover_image' => null,
            ]);
        }

        return redirect()->route('books.edit', $book->id)
            ->with('success', 'Cover buku berhasil dihapus.');
    }
}