@extends('layouts.app')

@section('title', 'Login - Sistem Informasi Perpustakaan')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">
                Login Sistem Informasi Perpustakaan
            </div>
            <div class="card-body">
                <form action="{{ route('login.process') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Masuk</button>
                </form>
                <hr>
                <small class="text-muted">Akun Seeder: <code>admin@perpustakaan.test</code> / <code>password123</code></small>
            </div>
        </div>
    </div>
</div>
@endsection
