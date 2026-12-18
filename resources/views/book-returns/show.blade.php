@extends('layouts.app')

@section('title', 'Detail Pengembalian Buku')

@section('content')
<div class="container py-4">
    <x-alert />

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0">Detail Pengembalian #{{ $bookReturn->id }}</h2>
                <div class="d-flex gap-2">
                    <a href="{{ route('book-returns.edit', $bookReturn) }}" class="btn btn-warning">Edit</a>
                    <a href="{{ route('book-returns.index') }}" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </div>

            @php
                $due = \Carbon\Carbon::parse($bookReturn->borrowing->due_date);
                $return = \Carbon\Carbon::parse($bookReturn->return_date);
                $lateDays = $return->copy()->startOfDay()->gt($due->copy()->startOfDay())
                    ? (int) $due->copy()->startOfDay()->diffInDays($return->copy()->startOfDay())
                    : 0;
            @endphp

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th class="bg-light w-35">Kode & Nama Anggota</th>
                                <td>[{{ $bookReturn->borrowing->member->member_code ?? '-' }}] {{ $bookReturn->borrowing->member->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Judul Buku</th>
                                <td>{{ $bookReturn->borrowing->book->title ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Kategori Buku</th>
                                <td>{{ $bookReturn->borrowing->book->category->name ?? 'Tanpa Kategori' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tanggal Pinjam</th>
                                <td>{{ \Carbon\Carbon::parse($bookReturn->borrowing->borrow_date)->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Jatuh Tempo</th>
                                <td>{{ $due->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tanggal Dikembalikan</th>
                                <td>{{ $return->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Status Peminjaman</th>
                                <td><span class="badge bg-success text-uppercase">{{ $bookReturn->borrowing->status }}</span></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Keterlambatan</th>
                                <td>{{ $lateDays }} hari</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Total Denda</th>
                                <td class="fw-bold {{ $bookReturn->fine > 0 ? 'text-danger' : 'text-success' }}">
                                    Rp {{ number_format($bookReturn->fine, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Catatan</th>
                                <td>{{ $bookReturn->notes ?: '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection