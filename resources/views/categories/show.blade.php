
@extends('layouts.app')

@section('title', 'Detail Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Detail Kategori</h2>
        <p class="text-muted mb-0">Informasi lengkap kategori buku.</p>
    </div>

    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <div class="mb-3">
            <label class="text-muted small">Nama Kategori</label>
            <h5 class="fw-bold">{{ $category->name }}</h5>
        </div>

        <div class="mb-4">
            <label class="text-muted small">Deskripsi</label>
            <p>{{ $category->description ?: 'Tidak ada deskripsi.' }}</p>
        </div>

        <hr>

        <h5 class="fw-bold mb-3">
            Daftar Buku dalam Kategori
            <span class="badge bg-info text-dark">
                {{ $category->books->count() }} buku
            </span>
        </h5>

        @if($category->books->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>ISBN</th>
                            <th>Stok</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($category->books as $book)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $book->title }}</td>
                                <td>{{ $book->author }}</td>
                                <td>{{ $book->isbn }}</td>
                                <td>{{ $book->stock }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info mb-0">
                Belum ada buku dalam kategori ini.
            </div>
        @endif

        <div class="mt-4">
            <a href="{{ route('categories.edit', $category) }}"
               class="btn btn-warning">
                Edit Kategori
            </a>
        </div>
    </div>
</div>
@endsection
