@extends('layouts.app')

@section('title', 'Data Buku')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Data Buku</h2>
        <p class="text-muted mb-0">
            Kelola koleksi buku perpustakaan.
        </p>
    </div>

    <a href="{{ route('books.create') }}" class="btn btn-primary">
        + Tambah Buku
    </a>
</div>

{{-- Form pencarian --}}
<form action="{{ route('books.index') }}" method="GET" class="mb-3">
    <div class="row g-2">
        <div class="col-md-5">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Cari judul, penulis, ISBN, atau kategori..."
                value="{{ $search }}"
            >
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-outline-primary">
                Cari
            </button>
        </div>

        @if($search)
            <div class="col-auto">
                <a href="{{ route('books.index') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        @endif
    </div>
</form>

{{-- Tabel buku --}}
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Cover</th>
                        <th>Judul Buku</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>ISBN</th>
                        <th>Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($books as $book)
                        <tr>
                            <td>
                                {{ $books->firstItem() + $loop->index }}
                            </td>

                            <td>
                                @if($book->cover_image)
                                    <img
                                        src="{{ asset('storage/' . $book->cover_image) }}"
                                        alt="Cover {{ $book->title }}"
                                        class="rounded border"
                                        style="width:55px; height:75px; object-fit:cover;"
                                    >
                                @else
                                    <div class="bg-light border rounded text-muted
                                                d-flex align-items-center justify-content-center
                                                text-center"
                                         style="width:55px; height:75px; font-size:11px;">
                                        Tanpa<br>Cover
                                    </div>
                                @endif
                            </td>

                            <td class="fw-semibold">
                                {{ $book->title }}
                            </td>

                            <td>
                                {{ $book->category?->name ?? '-' }}
                            </td>

                            <td>{{ $book->author }}</td>

                            <td>{{ $book->isbn }}</td>

                            <td>
                                <span class="badge text-bg-primary">
                                    {{ $book->stock }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="{{ route('books.show', $book->id) }}"
                                       class="btn btn-sm btn-info text-white">
                                        Detail
                                    </a>

                                    <a href="{{ route('books.edit', $book->id) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('books.destroy', $book->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Belum ada data buku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="card-footer bg-white">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <small class="text-muted">
                Menampilkan {{ $books->firstItem() ?? 0 }}
                - {{ $books->lastItem() ?? 0 }}
                dari {{ $books->total() }} buku
            </small>

            {{ $books->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

@endsection