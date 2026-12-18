@extends('layouts.app')

@section('title', 'Tambah Peminjaman - Sistem Informasi Perpustakaan')

@section('content')
<h2 class="fw-bold mb-3">Tambah Peminjaman</h2>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('borrowings.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="member_id" class="form-label">Anggota <span class="text-danger">*</span></label>
                    <select name="member_id" id="member_id" class="form-select @error('member_id') is-invalid @enderror">
                        <option value="">-- Pilih Anggota --</option>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}" @selected(old('member_id') == $member->id)>
                                {{ $member->member_code }} - {{ $member->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('member_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="book_id" class="form-label">Buku <span class="text-danger">*</span></label>
                    <select name="book_id" id="book_id" class="form-select @error('book_id') is-invalid @enderror">
                        <option value="">-- Pilih Buku --</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>
                                {{ $book->title }} (stok: {{ $book->stock }})
                            </option>
                        @endforeach
                    </select>
                    @error('book_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Buku dengan stok 0 tidak bisa dipinjam.</div>
                </div>

                <div class="col-md-6">
                    <label for="borrow_date" class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                    <input type="date" name="borrow_date" id="borrow_date"
                           class="form-control @error('borrow_date') is-invalid @enderror"
                           value="{{ old('borrow_date', now()->toDateString()) }}">
                    @error('borrow_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="due_date" class="form-label">Tanggal Jatuh Tempo <span class="text-danger">*</span></label>
                    <input type="date" name="due_date" id="due_date"
                           class="form-control @error('due_date') is-invalid @enderror"
                           value="{{ old('due_date', now()->addDays(7)->toDateString()) }}">
                    @error('due_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
