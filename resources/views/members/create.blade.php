@extends('layouts.app')

@section('title', 'Tambah Anggota - Sistem Informasi Perpustakaan')

@section('content')
<h2 class="fw-bold mb-3">Tambah Anggota</h2>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('members.store') }}" method="POST">
            @csrf

            @include('members._form', ['member' => null])

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('members.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
