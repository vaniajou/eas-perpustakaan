@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Detail Buku</h2>
        <p class="text-muted mb-0">Informasi lengkap koleksi buku.</p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('books.edit', $book->id) }}"
           class="btn btn-warning">
            Edit Buku
        </a>

        <a href="{{ route('books.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">

        <div class="row g-4">

            <div class="col-md-4 text-center">
                @if($book->cover_image)
                    <img
                        src="{{ asset('storage/' . $book->cover_image) }}"
                        alt="Cover {{ $book->title }}"
                        class="img-fluid rounded border shadow-sm"
                        style="max-height:350px;"
                    >
                @else
                    <div class="bg-light border rounded d-flex
                                align-items-center justify-content-center
                                mx-auto text-muted"
                         style="width:200px; height:280px;">
                        Tanpa Cover
                    </div>
                @endif
            </div>

            <div class="col-md-8">
                <h3 class="fw-bold mb-4">{{ $book->title }}</h3>

                <table class="table table-bordered">
                    <tr>
                        <th style="width:35%;">Judul Buku</th>
                        <td>{{ $book->title }}</td>
                    </tr>

                    <tr>
                        <th>Kategori</th>
                        <td>{{ $book->category?->name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Penulis</th>
                        <td>{{ $book->author }}</td>
                    </tr>

                    <tr>
                        <th>ISBN</th>
                        <td>{{ $book->isbn }}</td>
                    </tr>

                    <tr>
                        <th>Stok</th>
                        <td>
                            <span class="badge text-bg-primary">
                                {{ $book->stock }}
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <th>Tanggal Dibuat</th>
                        <td>{{ $book->created_at?->format('d-m-Y H:i') }}</td>
                    </tr>

                    <tr>
                        <th>Terakhir Diperbarui</th>
                        <td>{{ $book->updated_at?->format('d-m-Y H:i') }}</td>
                    </tr>
                </table>

            </div>

        </div>

    </div>
</div>

@endsection