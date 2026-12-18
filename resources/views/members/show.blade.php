@extends('layouts.app')

@section('title', 'Detail Anggota - Sistem Informasi Perpustakaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold mb-0">Detail Anggota</h2>
    <a href="{{ route('members.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <table class="table table-borderless mb-0">
            <tr>
                <th style="width: 180px">Kode Anggota</th>
                <td><span class="badge text-bg-secondary">{{ $member->member_code }}</span></td>
            </tr>
            <tr>
                <th>Nama</th>
                <td>{{ $member->name }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $member->email }}</td>
            </tr>
            <tr>
                <th>No. Telepon</th>
                <td>{{ $member->phone }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $member->address }}</td>
            </tr>
        </table>
    </div>
    <div class="card-footer bg-white">
        <a href="{{ route('members.edit', $member) }}" class="btn btn-sm btn-warning">Edit</a>
    </div>
</div>

<h5 class="fw-bold mb-2">Riwayat Peminjaman ({{ $member->borrowings->count() }})</h5>
<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($member->borrowings as $borrowing)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $borrowing->book->title ?? 'Buku tidak ditemukan' }}</td>
                            <td>{{ $borrowing->borrow_date->format('d-m-Y') }}</td>
                            <td>{{ $borrowing->due_date->format('d-m-Y') }}</td>
                            <td>
                                @if($borrowing->status === 'dipinjam')
                                    <span class="badge text-bg-warning">Dipinjam</span>
                                @else
                                    <span class="badge text-bg-success">Dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Anggota ini belum pernah meminjam buku.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
