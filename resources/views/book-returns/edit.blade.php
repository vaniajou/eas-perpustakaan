@extends('layouts.app')

@section('title', 'Edit Data Pengembalian')

@section('content')
<div class="container py-4">
    <x-alert />

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0">Edit Data Pengembalian</h2>
                <a href="{{ route('book-returns.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="alert alert-light border mb-4">
                        <div class="row g-2 small">
                            <div class="col-md-6">
                                <span class="text-muted d-block">Anggota</span>
                                <strong>[{{ $bookReturn->borrowing->member->member_code ?? '-' }}] {{ $bookReturn->borrowing->member->name ?? '-' }}</strong>
                            </div>
                            <div class="col-md-6">
                                <span class="text-muted d-block">Buku</span>
                                <strong>{{ $bookReturn->borrowing->book->title ?? '-' }}</strong>
                            </div>
                            <div class="col-md-6">
                                <span class="text-muted d-block">Tanggal Pinjam</span>
                                <strong>{{ \Carbon\Carbon::parse($bookReturn->borrowing->borrow_date)->format('d/m/Y') }}</strong>
                            </div>
                            <div class="col-md-6">
                                <span class="text-muted d-block">Jatuh Tempo</span>
                                <strong>{{ \Carbon\Carbon::parse($bookReturn->borrowing->due_date)->format('d/m/Y') }}</strong>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('book-returns.update', $bookReturn) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="return_date" class="form-label fw-semibold">
                                Tanggal Pengembalian <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="return_date" id="return_date"
                                   value="{{ old('return_date', \Carbon\Carbon::parse($bookReturn->return_date)->format('Y-m-d')) }}"
                                   class="form-control @error('return_date') is-invalid @enderror" required>
                            @error('return_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Mengubah tanggal pengembalian akan menghitung ulang denda otomatis (Rp 2.000/hari).</div>
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="form-label fw-semibold">Catatan Pengembalian (Opsional)</label>
                            <textarea name="notes" id="notes" rows="3"
                                      class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $bookReturn->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('book-returns.index') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection