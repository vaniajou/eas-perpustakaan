@extends('layouts.app')

@section('title', 'Edit Peminjaman - Sistem Informasi Perpustakaan')

@section('content')
<h2 class="fw-bold mb-3">Edit Peminjaman</h2>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="alert alert-info">
            Hanya <strong>tanggal jatuh tempo</strong> yang bisa diubah. Anggota, buku, dan tanggal pinjam dikunci.
        </div>

        <form action="{{ route('borrowings.update', $borrowing) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Anggota</label>
                    <input type="text" class="form-control" disabled
                           value="{{ $borrowing->member->member_code ?? '' }} - {{ $borrowing->member->name ?? '-' }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Buku</label>
                    <input type="text" class="form-control" disabled value="{{ $borrowing->book->title ?? '-' }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="date" class="form-control" disabled value="{{ $borrowing->borrow_date->toDateString() }}">
                </div>

                <div class="col-md-6">
                    <label for="due_date" class="form-label">Tanggal Jatuh Tempo <span class="text-danger">*</span></label>
                    <input type="date" name="due_date" id="due_date"
                           class="form-control @error('due_date') is-invalid @enderror"
                           value="{{ old('due_date', $borrowing->due_date->toDateString()) }}">
                    @error('due_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
