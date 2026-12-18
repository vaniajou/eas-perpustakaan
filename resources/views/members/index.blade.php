@extends('layouts.app')

@section('title', 'Data Anggota - Sistem Informasi Perpustakaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold mb-0">Data Anggota</h2>
    <a href="{{ route('members.create') }}" class="btn btn-primary">+ Tambah Anggota</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        {{-- Pencarian --}}
        <form action="{{ route('members.index') }}" method="GET" class="row g-2 mb-3">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control"
                       placeholder="Cari kode, nama, email, atau telepon..." value="{{ $search }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
                @if($search)
                    <a href="{{ route('members.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th style="width: 50px">No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th class="text-center">Riwayat Pinjam</th>
                        <th style="width: 200px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $member)
                        <tr>
                            <td>{{ $members->firstItem() + $loop->index }}</td>
                            <td><span class="badge text-bg-secondary">{{ $member->member_code }}</span></td>
                            <td>{{ $member->name }}</td>
                            <td>{{ $member->email }}</td>
                            <td>{{ $member->phone }}</td>
                            <td class="text-center">{{ $member->borrowings_count }}x</td>
                            <td>
                                <a href="{{ route('members.show', $member) }}" class="btn btn-sm btn-info text-white">Detail</a>
                                <a href="{{ route('members.edit', $member) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('members.destroy', $member) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm(@js('Yakin hapus anggota ' . $member->name . '?'))">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                {{ $search ? 'Anggota dengan kata kunci "' . $search . '" tidak ditemukan.' : 'Belum ada data anggota.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $members->links() }}
        </div>
    </div>
</div>
@endsection
