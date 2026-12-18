<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Member;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCategories = Category::count();
        $totalBooks = Book::count();
        $totalMembers = Member::count();
        $activeBorrowings = Borrowing::where('status', 'dipinjam')->count();

        return view('dashboard', compact('totalCategories', 'totalBooks', 'totalMembers', 'activeBorrowings'));
    }
}
