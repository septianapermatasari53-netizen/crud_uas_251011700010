<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin') · Sahabat Satwa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-shell">
    <nav class="navbar admin-topbar">
        <div class="container py-2">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('admin.hewans.index') }}">
                <span class="brand-mark">✦</span> Sahabat Satwa <span class="ms-2 muted fs-6 fw-normal">/ Admin</span>
            </a>
            <div class="d-flex align-items-center gap-3">
                <a class="btn btn-sm btn-outline-forest d-none d-sm-inline-flex" href="{{ route('home') }}">Lihat halaman publik</a>
                <span class="small muted d-none d-md-inline">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-forest" type="submit">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="admin-main">
        <div class="container">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @yield('content')
        </div>
    </main>
</body>
</html>
