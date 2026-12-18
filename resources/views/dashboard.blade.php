@extends('layouts.app')

@section('title', 'Dashboard - Sistem Informasi Perpustakaan')

@section('content')
<h2 class="mb-4 fw-bold">Dashboard Perpustakaan</h2>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card text-bg-primary shadow-sm">
            <div class="card-body">
                <h6 class="card-title">Total Kategori</h6>
                <p class="display-6 fw-bold mb-0">{{ $totalCategories }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-success shadow-sm">
            <div class="card-body">
                <h6 class="card-title">Total Buku</h6>
                <p class="display-6 fw-bold mb-0">{{ $totalBooks }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-info shadow-sm text-white">
            <div class="card-body">
                <h6 class="card-title">Total Anggota</h6>
                <p class="display-6 fw-bold mb-0">{{ $totalMembers }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-warning shadow-sm text-dark">
            <div class="card-body">
                <h6 class="card-title">Peminjaman Aktif</h6>
                <p class="display-6 fw-bold mb-0">{{ $activeBorrowings }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
