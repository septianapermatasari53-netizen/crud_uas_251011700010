<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sahabat Satwa') · Sahabat Satwa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg site-nav">
        <div class="container py-2">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <span class="brand-mark">✦</span> Sahabat Satwa
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav" aria-controls="publicNav" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="publicNav">
                <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <a class="nav-link" href="{{ route('home') }}#koleksi">Koleksi hewan</a>
                    <a class="btn btn-outline-forest btn-sm px-3" href="{{ route('login') }}">Masuk admin <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </div>
    </nav>

    @if (session('status'))
        <div class="container mt-3">
            <div class="alert alert-success mb-0">{{ session('status') }}</div>
        </div>
    @endif

    @yield('content')

    <footer class="site-footer">
        <div class="container d-flex flex-column flex-sm-row justify-content-between gap-2">
            <span>© {{ date('Y') }} Sahabat Satwa · Data hewan peliharaan</span>
            <span>Dibuat untuk Rekayasa Web · NIM 251011700010</span>
        </div>
    </footer>
</body>
</html>
