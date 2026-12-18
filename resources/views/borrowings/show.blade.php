@extends('layouts.app')

@section('title', 'Detail Peminjaman - Sistem Informasi Perpustakaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold mb-0">Detail Peminjaman</h2>
    <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Kembali</a>
</div>

@php
    $isLate = $borrowing->status === 'dipinjam' && $borrowing->due_date->lt(today());
@endphp

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-borderless mb-0">
            <tr>
                <th style="width: 180px">Anggota</th>
                <td>
                    @if($borrowing->member)
                        <a href="{{ route('members.show', $borrowing->member) }}">
                            {{ $borrowing->member->member_code }} - {{ $borrowing->member->name }}
                        </a>
                    @else
                        -
                    @endif
                </td>
            </tr>
            <tr>
                <th>Buku</th>
                <td>{{ $borrowing->book->title ?? '-' }} <span class="text-muted">({{ $borrowing->book->author ?? '-' }})</span></td>
            </tr>
            <tr>
                <th>Tanggal Pinjam</th>
                <td>{{ $borrowing->borrow_date->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <th>Jatuh Tempo</th>
                <td class="{{ $isLate ? 'text-danger fw-semibold' : '' }}">
                    {{ $borrowing->due_date->format('d-m-Y') }}
                    @if($isLate)
                        (terlambat {{ (int) $borrowing->due_date->diffInDays(today()) }} hari)
                    @endif
                </td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    @if($borrowing->status === 'dipinjam')
                        <span class="badge text-bg-warning">Dipinjam</span>
                    @else
                        <span class="badge text-bg-success">Dikembalikan</span>
                    @endif
                </td>
            </tr>
            @if($borrowing->bookReturn)
                <tr>
                    <th>Tanggal Kembali</th>
                    <td>{{ $borrowing->bookReturn->return_date->format('d-m-Y') }}</td>
                </tr>
                <tr>
                    <th>Denda</th>
                    <td>Rp {{ number_format($borrowing->bookReturn->fine, 0, ',', '.') }}</td>
                </tr>
            @endif
        </table>
    </div>
    @if($borrowing->status === 'dipinjam')
        <div class="card-footer bg-white">
            <a href="{{ route('borrowings.edit', $borrowing) }}" class="btn btn-sm btn-warning">Edit Jatuh Tempo</a>
        </div>
    @endif
</div>
@endsection
