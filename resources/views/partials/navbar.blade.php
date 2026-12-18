<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Perpustakaan App</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        @auth
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}"
                       href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                @if(Route::has('categories.index'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('categories.*') ? 'active fw-semibold' : '' }}"
                       href="{{ route('categories.index') }}">Kategori</a>
                </li>
                @endif
                @if(Route::has('books.index'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('books.*') ? 'active fw-semibold' : '' }}"
                       href="{{ route('books.index') }}">Buku</a>
                </li>
                @endif
                @if(Route::has('members.index'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('members.*') ? 'active fw-semibold' : '' }}"
                       href="{{ route('members.index') }}">Anggota</a>
                </li>
                @endif
                @if(Route::has('borrowings.index'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('borrowings.*') ? 'active fw-semibold' : '' }}"
                       href="{{ route('borrowings.index') }}">Peminjaman</a>
                </li>
                @endif
                @if(Route::has('book-returns.index'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('book-returns.*') ? 'active fw-semibold' : '' }}"
                       href="{{ route('book-returns.index') }}">Pengembalian</a>
                </li>
                @endif
                @if(Route::has('reports.join'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reports.join') ? 'active fw-semibold' : '' }}"
                       href="{{ route('reports.join') }}">Laporan Join</a>
                </li>
                @endif
            </ul>

            <form action="{{ route('logout') }}" method="POST" class="d-flex">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Logout ({{ auth()->user()->name }})</button>
            </form>
        </div>
        @endauth
    </div>
</nav>
