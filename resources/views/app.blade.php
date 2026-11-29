<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi Perpustakaan')</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #F1F5F9;
            color: #1E293B;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .top-header {
            background-color: #1B365D;
            color: #FFFFFF;
            padding: 18px 24px 14px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.15);
        }
        .header-title {
            text-align: center;
            margin: 0 0 14px 0;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .navbar-container {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 12px;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
        }
        .nav-menu {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }
        .nav-box {
            display: inline-block;
            padding: 7px 14px;
            background-color: rgba(255, 255, 255, 0.1);
            color: #F8FAFC;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-radius: 6px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            transition: all 0.2s ease;
        }
        .nav-box:hover {
            background-color: rgba(255, 255, 255, 0.22);
            border-color: rgba(255, 255, 255, 0.45);
        }
        .nav-box.active {
            background-color: #FFFFFF;
            color: #1B365D;
            font-weight: 700;
            border-color: #FFFFFF;
        }
        .nav-box-admin {
            border-color: #38BDF8;
            color: #BAE6FD;
        }
        .nav-box-admin.active {
            background-color: #38BDF8;
            color: #0F172A;
            border-color: #38BDF8;
        }
        .user-area {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .user-badge {
            background-color: rgba(255, 255, 255, 0.12);
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            color: #E2E8F0;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        .btn-logout {
            background-color: #DC2626;
            color: #FFFFFF;
            border: none;
            padding: 7px 14px;
            cursor: pointer;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            transition: background-color 0.2s ease;
        }
        .btn-logout:hover {
            background-color: #B91C1C;
        }
        .main-wrapper {
            max-width: 1280px;
            width: 100%;
            margin: 24px auto;
            padding: 0 20px;
            flex: 1;
        }
        .app-footer {
            text-align: center;
            padding: 16px;
            font-size: 13px;
            color: #64748B;
            border-top: 1px solid #CBD5E1;
            background-color: #E2E8F0;
            margin-top: auto;
        }
    </style>
</head>
<body>
    <header class="top-header">
        <h1 class="header-title">Sistem Informasi Perpustakaan</h1>

        @auth
            <nav class="navbar-container">
                <div class="nav-menu">
                    <a href="{{ route('dashboard') }}" class="nav-box {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('books.index') }}" class="nav-box {{ request()->routeIs('books.*') ? 'active' : '' }}">Books</a>
                    <a href="{{ route('categories.index') }}" class="nav-box {{ request()->routeIs('categories.*') ? 'active' : '' }}">Categories</a>
                    <a href="{{ route('members.index') }}" class="nav-box {{ request()->routeIs('members.*') ? 'active' : '' }}">Members</a>
                    <a href="{{ route('borrowings.index') }}" class="nav-box {{ request()->routeIs('borrowings.*') ? 'active' : '' }}">Borrowings</a>
                    @can('manage-users')
                        <a href="{{ route('users.index') }}" class="nav-box nav-box-admin {{ request()->routeIs('users.*') ? 'active' : '' }}">Kelola Pengguna</a>
                    @endcan
                </div>

                <div class="user-area">
                    <span class="user-badge">
                        {{ auth()->user()->name }} (<strong>{{ auth()->user()->role }}</strong>)
                    </span>
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn-logout">Logout</button>
                    </form>
                </div>
            </nav>
        @endauth
    </header>

    <main class="main-wrapper">
        @yield('content')
    </main>

    <footer class="app-footer">
        Sistem Informasi Perpustakaan - UAS Pemrograman Web Framework
    </footer>
</body>
</html>