@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Tambah Buku</h2>
    <p class="text-muted">Masukkan informasi buku baru.</p>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">

        <form action="{{ route('books.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Judul Buku</label>
                <input type="text"
                       name="title"
                       class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title') }}"
                       placeholder="Masukkan judul buku">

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
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                       value="{{ old('author') }}"
                       placeholder="Masukkan nama penulis">

                @error('author')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">ISBN</label>
                <input type="text"
                       name="isbn"
                       class="form-control @error('isbn') is-invalid @enderror"
                       value="{{ old('isbn') }}"
                       placeholder="Masukkan nomor ISBN">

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
                       value="{{ old('stock', 0) }}">

                @error('stock')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Cover Buku</label>
                <input type="file"
                       name="cover_image"
                       class="form-control @error('cover_image') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png">

                <small class="text-muted">
                    Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                </small>

                @error('cover_image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Simpan Buku
                </button>

                <a href="{{ route('books.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

@endsection