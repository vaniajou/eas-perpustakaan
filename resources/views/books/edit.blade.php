@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Edit Buku</h2>
    <p class="text-muted">Perbarui informasi buku perpustakaan.</p>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">

        <form action="{{ route('books.update', $book->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Judul Buku</label>
                <input type="text"
                       name="title"
                       class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title', $book->title) }}">

                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="category_id"
                        class="form-select @error('category_id') is-invalid @enderror">

                    <option value="">Pilih Kategori</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>

                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Penulis</label>
                <input type="text"
                       name="author"
                       class="form-control @error('author') is-invalid @enderror"
                       value="{{ old('author', $book->author) }}">

                @error('author')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">ISBN</label>
                <input type="text"
                       name="isbn"
                       class="form-control @error('isbn') is-invalid @enderror"
                       value="{{ old('isbn', $book->isbn) }}">

                @error('isbn')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Stok Buku</label>
                <input type="number"
                       name="stock"
                       min="0"
                       class="form-control @error('stock') is-invalid @enderror"
                       value="{{ old('stock', $book->stock) }}">

                @error('stock')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Cover Saat Ini</label>

                @if($book->cover_image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $book->cover_image) }}"
                             alt="Cover buku"
                             class="rounded border"
                             style="width:110px; height:150px; object-fit:cover;">
                    </div>

                    <button type="submit"
                            form="delete-cover-form"
                            class="btn btn-sm btn-outline-danger mb-3"
                            onclick="return confirm('Yakin ingin menghapus cover buku ini?')">
                        Hapus Cover
                    </button>
                @else
                    <p class="text-muted">Buku belum memiliki cover.</p>
                @endif
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Ganti Cover Buku</label>
                <input type="file"
                       name="cover_image"
                       class="form-control @error('cover_image') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png">

                <small class="text-muted">
                    JPG, JPEG, atau PNG. Maksimal 2 MB.
                    Kosongkan jika tidak ingin mengganti cover.
                </small>

                @error('cover_image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('books.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

        @if($book->cover_image)
            <form id="delete-cover-form"
                  action="{{ route('books.cover.destroy', $book->id) }}"
                  method="POST"
                  class="d-none">
                @csrf
                @method('DELETE')
            </form>
        @endif

    </div>
</div>

@endsection