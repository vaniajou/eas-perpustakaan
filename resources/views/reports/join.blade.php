@extends('layouts.app')

@section('title', 'Laporan 3 Jenis Join Perpustakaan')

@section('content')
<div class="container py-4">
    <x-alert />

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="mb-1">Laporan Data Perpustakaan (3 Jenis Join)</h2>
            <p class="text-muted mb-0">Implementasi <code>INNER JOIN</code>, <code>LEFT JOIN</code>, dan <code>RIGHT JOIN</code> dengan alias kolom &amp; fallback <code>NULL</code>.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="#inner-join" class="btn btn-sm btn-outline-primary">1. Inner Join ({{ $innerJoins->count() }})</a>
            <a href="#left-join" class="btn btn-sm btn-outline-success">2. Left Join ({{ $leftJoins->count() }})</a>
            <a href="#right-join" class="btn btn-sm btn-outline-info">3. Right Join ({{ $rightJoins->count() }})</a>
            <a href="{{ route('book-returns.index') }}" class="btn btn-sm btn-secondary">Ke Pengembalian</a>
        </div>
    </div>

    {{-- 1. INNER JOIN --}}
    <div id="inner-join" class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <div>
                <strong>1. INNER JOIN — Transaksi Peminjaman Selesai (Sudah Dikembalikan)</strong>
                <div class="small opacity-75">Tabel: <code>borrowings</code> INNER JOIN <code>book_returns</code>, <code>members</code>, <code>books</code></div>
            </div>
            <span class="badge bg-light text-primary">{{ $innerJoins->count() }} Data</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>ID Pinjam</th>
                            <th>Anggota</th>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Tgl Kembali</th>
                            <th>Denda</th>
                            <th class="pe-3">Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($innerJoins as $index => $row)
                            <tr>
                                <td class="ps-3">{{ $index + 1 }}</td>
                                <td>#{{ $row->borrowing_id }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $row->member_name }}</div>
                                    <small class="text-muted">{{ $row->member_code }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $row->book_title }}</div>
                                    <small class="text-muted">ISBN: {{ $row->book_isbn }}</small>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($row->borrow_date)->format('d/m/Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($row->due_date)->format('d/m/Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($row->return_date)->format('d/m/Y') }}</td>
                                <td>
                                    @if ($row->fine > 0)
                                        <span class="badge bg-danger">Rp {{ number_format($row->fine, 0, ',', '.') }}</span>
                                    @else
                                        <span class="badge bg-success">Rp 0</span>
                                    @endif
                                </td>
                                <td class="pe-3">{{ $row->return_notes ?? 'Tidak ada catatan' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">Belum ada transaksi selesai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 2. LEFT JOIN --}}
    <div id="left-join" class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <div>
                <strong>2. LEFT JOIN — Semua Buku &amp; Riwayat Peminjamannya</strong>
                <div class="small opacity-75">Tabel: <code>books</code> LEFT JOIN <code>categories</code>, <code>borrowings</code>, <code>members</code> (Buku belum dipinjam tetap tampil)</div>
            </div>
            <span class="badge bg-light text-success">{{ $leftJoins->count() }} Baris</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Judul Buku &amp; Penulis</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Peminjam</th>
                            <th>Tgl Pinjam</th>
                            <th class="pe-3">Status Peminjaman</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($leftJoins as $index => $row)
                            <tr class="{{ is_null($row->borrowing_id) ? 'table-warning' : '' }}">
                                <td class="ps-3">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $row->book_title }}</div>
                                    <small class="text-muted">{{ $row->book_author }} (ISBN: {{ $row->book_isbn }})</small>
                                </td>
                                <td>{{ $row->category_name ?? 'Tanpa Kategori' }}</td>
                                <td>{{ $row->book_stock }}</td>
                                <td>
                                    @if ($row->member_name)
                                        <span class="fw-semibold">{{ $row->member_name }}</span>
                                        <small class="text-muted d-block">{{ $row->member_code }}</small>
                                    @else
                                        <span class="text-muted fst-italic">Belum Pernah Dipinjam</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $row->borrow_date ? \Carbon\Carbon::parse($row->borrow_date)->format('d/m/Y') : '-' }}
                                </td>
                                <td class="pe-3">
                                    @if ($row->borrowing_status === 'dipinjam')
                                        <span class="badge bg-warning text-dark">Dipinjam</span>
                                    @elseif ($row->borrowing_status === 'dikembalikan')
                                        <span class="badge bg-success">Dikembalikan</span>
                                    @else
                                        <span class="badge bg-secondary">Belum Ada Peminjaman</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Data buku masih kosong.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 3. RIGHT JOIN --}}
    <div id="right-join" class="card border-0 shadow-sm">
        <div class="card-header bg-info text-dark d-flex justify-content-between align-items-center">
            <div>
                <strong>3. RIGHT JOIN — Semua Anggota &amp; Buku yang Pernah Dipinjam</strong>
                <div class="small">Tabel: <code>borrowings</code> RIGHT JOIN <code>members</code> lalu LEFT JOIN <code>books</code> (Anggota belum meminjam tetap tampil)</div>
            </div>
            <span class="badge bg-dark text-white">{{ $rightJoins->count() }} Baris</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Kode &amp; Nama Anggota</th>
                            <th>Kontak</th>
                            <th>Judul Buku Dipinjam</th>
                            <th>Tgl Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th class="pe-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rightJoins as $index => $row)
                            <tr class="{{ is_null($row->borrowing_id) ? 'table-info' : '' }}">
                                <td class="ps-3">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $row->member_name }}</div>
                                    <small class="text-muted">{{ $row->member_code }}</small>
                                </td>
                                <td>
                                    <div>{{ $row->member_email }}</div>
                                    <small class="text-muted">{{ $row->member_phone }}</small>
                                </td>
                                <td>
                                    @if ($row->book_title)
                                        <div class="fw-semibold">{{ $row->book_title }}</div>
                                        <small class="text-muted">ISBN: {{ $row->book_isbn }}</small>
                                    @else
                                        <span class="text-muted fst-italic">Belum Pernah Meminjam</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $row->borrow_date ? \Carbon\Carbon::parse($row->borrow_date)->format('d/m/Y') : '-' }}
                                </td>
                                <td>
                                    {{ $row->due_date ? \Carbon\Carbon::parse($row->due_date)->format('d/m/Y') : '-' }}
                                </td>
                                <td class="pe-3">
                                    @if ($row->borrowing_status === 'dipinjam')
                                        <span class="badge bg-warning text-dark">Dipinjam</span>
                                    @elseif ($row->borrowing_status === 'dikembalikan')
                                        <span class="badge bg-success">Dikembalikan</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Ada Transaksi</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Data anggota masih kosong.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection