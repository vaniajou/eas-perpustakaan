@extends('layouts.app')

@section('title', 'Daftar Pengembalian Buku')

@section('content')
<div class="container py-4">
    <x-alert />

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="mb-1">Pengembalian Buku</h2>
            <p class="text-muted mb-0">Kelola proses pengembalian buku dan perhitungan denda keterlambatan (Rp 2.000/hari).</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('reports.join') }}" class="btn btn-outline-secondary">
                Laporan 3 Join
            </a>
            <a href="{{ route('book-returns.create') }}" class="btn btn-primary">
                + Proses Pengembalian
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Peminjaman Aktif (Belum Kembali)</div>
                    <div class="fs-4 fw-bold text-warning">{{ $activeBorrowingsCount }} transaksi</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Transaksi Selesai</div>
                    <div class="fs-4 fw-bold text-success">{{ $bookReturns->total() }} transaksi</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Denda Terkumpul</div>
                    <div class="fs-4 fw-bold text-danger">Rp {{ number_format($totalFine, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Tgl Kembali</th>
                            <th>Denda</th>
                            <th>Catatan</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookReturns as $index => $return)
                            <tr>
                                <td class="ps-3">{{ $bookReturns->firstItem() + $index }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $return->borrowing->member->name ?? '-' }}</div>
                                    <small class="text-muted">{{ $return->borrowing->member->member_code ?? '-' }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $return->borrowing->book->title ?? '-' }}</div>
                                    <small class="text-muted">ISBN: {{ $return->borrowing->book->isbn ?? '-' }}</small>
                                </td>
                                <td>{{ $return->borrowing ? \Carbon\Carbon::parse($return->borrowing->borrow_date)->format('d/m/Y') : '-' }}</td>
                                <td>{{ $return->borrowing ? \Carbon\Carbon::parse($return->borrowing->due_date)->format('d/m/Y') : '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($return->return_date)->format('d/m/Y') }}</td>
                                <td>
                                    @if ($return->fine > 0)
                                        <span class="badge bg-danger">
                                            Rp {{ number_format($return->fine, 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span class="badge bg-success">Rp 0 (Tepat Waktu)</span>
                                    @endif
                                </td>
                                <td>{{ $return->notes ?: '-' }}</td>
                                <td class="text-end pe-3">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('book-returns.show', $return) }}" class="btn btn-outline-info">Detail</a>
                                        <a href="{{ route('book-returns.edit', $return) }}" class="btn btn-outline-warning">Edit</a>
                                        <form action="{{ route('book-returns.destroy', $return) }}" method="POST"
                                              onsubmit="return confirm('Hapus data pengembalian ini? Status peminjaman akan kembali menjadi dipinjam dan stok buku berkurang 1.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">
                                    Belum ada data pengembalian buku.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($bookReturns->hasPages())
            <div class="card-footer bg-white">
                {{ $bookReturns->links() }}
            </div>
        @endif
    </div>
</div>
@endsection