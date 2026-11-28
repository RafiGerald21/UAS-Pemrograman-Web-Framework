<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi Perpustakaan')</title>
</head>

<body style="font-family: sans-serif; margin: 20px;">
    <header>
        <h1 style="margin-bottom: 10px;">Sistem Informasi Perpustakaan</h1>

        @auth
            <nav style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                <div>
                    <a href="{{ route('dashboard') }}">Dashboard</a> |
                    <a href="{{ route('books.index') }}">Books</a> |
                    <a href="{{ route('categories.index') }}">Categories</a> |
                    <a href="{{ route('members.index') }}">Members</a> |
                    <a href="{{ route('borrowings.index') }}">Borrowings</a>
                    @can('manage-users')
                        | <a href="{{ route('users.index') }}" style="color: #17a2b8; font-weight: bold;">Kelola Pengguna</a>
                    @endcan
                </div>

                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 14px; color: #555;">
                        {{ auth()->user()->name }} ({{ auth()->user()->role }})
                    </span>
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" style="background-color: #d9534f; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 3px;">
                            Logout
                        </button>
                    </form>
                </div>
            </nav>
        @endauth
        <hr>
    </header>

    <main style="margin: 20px 0;">
        @yield('content')
    </main>

    <footer>
        <hr>
        <p style="font-size: 13px; color: #666">Sistem Informasi Perpustakaan - UAS Pemrograman Web Framework</p>
    </footer>
    </body>
    </html>
    