@extends('layouts.app')

@section('title', 'Edit Anggota - Sistem Informasi Perpustakaan')

@section('content')
<h2 class="fw-bold mb-3">Edit Anggota</h2>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('members.update', $member) }}" method="POST">
            @csrf
            @method('PUT')

            @include('members._form', ['member' => $member])

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('members.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
