<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookReturnController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// === Auth (Di luar middleware auth) ===
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // === Modul A5 (Kategori) ===
    Route::resource('categories', CategoryController::class);

    // === Modul A2 (Buku + Hapus Cover) ===
    Route::delete('books/{book}/cover', [BookController::class, 'destroyCover'])->name('books.cover.destroy');
    Route::resource('books', BookController::class);

    // === Modul A3 (Anggota & Peminjaman) ===
    Route::resource('members', MemberController::class);
    Route::resource('borrowings', BorrowingController::class);

    // === Modul A4 (Pengembalian & Laporan Join) ===
    Route::resource('book-returns', BookReturnController::class);
    Route::get('/reports/join', [ReportController::class, 'join'])->name('reports.join');
});
