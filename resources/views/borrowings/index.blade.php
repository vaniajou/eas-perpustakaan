@extends('layouts.app')

@section('title', 'Data Peminjaman - Sistem Informasi Perpustakaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold mb-0">Data Peminjaman</h2>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">+ Tambah Peminjaman</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        {{-- Pencarian & filter status --}}
        <form action="{{ route('borrowings.index') }}" method="GET" class="row g-2 mb-3">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control"
                       placeholder="Cari nama/kode anggota atau judul buku..." value="{{ $search }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="dipinjam" @selected($status === 'dipinjam')>Dipinjam</option>
                    <option value="dikembalikan" @selected($status === 'dikembalikan')>Dikembalikan</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
                @if($search || $status)
                    <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th style="width: 50px">No</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th style="width: 200px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $borrowing)
                        @php
                            $isLate = $borrowing->status === 'dipinjam' && $borrowing->due_date->lt(today());
                        @endphp
                        <tr>
                            <td>{{ $borrowings->firstItem() + $loop->index }}</td>
                            <td>
                                {{ $borrowing->member->name ?? '-' }}
                                <div class="small text-muted">{{ $borrowing->member->member_code ?? '' }}</div>
                            </td>
                            <td>{{ $borrowing->book->title ?? '-' }}</td>
                            <td>{{ $borrowing->borrow_date->format('d-m-Y') }}</td>
                            <td class="{{ $isLate ? 'text-danger fw-semibold' : '' }}">
                                {{ $borrowing->due_date->format('d-m-Y') }}
                            </td>
                            <td>
                                @if($borrowing->status === 'dipinjam')
                                    <span class="badge text-bg-warning">Dipinjam</span>
                                    @if($isLate)
                                        <span class="badge text-bg-danger">Terlambat</span>
                                    @endif
                                @else
                                    <span class="badge text-bg-success">Dikembalikan</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('borrowings.show', $borrowing) }}" class="btn btn-sm btn-info text-white">Detail</a>
                                @if($borrowing->status === 'dipinjam')
                                    <a href="{{ route('borrowings.edit', $borrowing) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('borrowings.destroy', $borrowing) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin hapus peminjaman ini? Stok buku akan dikembalikan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                {{ ($search || $status) ? 'Data peminjaman tidak ditemukan.' : 'Belum ada data peminjaman.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $borrowings->links() }}
        </div>
    </div>
</div>
@endsection
