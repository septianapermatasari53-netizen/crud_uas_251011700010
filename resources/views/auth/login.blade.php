@extends('layouts.public')

@section('title', 'Login Admin')

@section('content')
    <main class="login-wrap">
        <section class="login-card">
            <div class="brand-mark mb-3">✦</div>
            <div class="section-kicker">Area pengelola</div>
            <h1 class="h2 fw-bold mt-2">Selamat datang kembali.</h1>
            <p class="muted mb-4">Masuk untuk mengelola data hewan peliharaan.</p>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="username">Username</label>
                    <input class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus>
                    @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="password">Password</label>
                    <input class="form-control" id="password" type="password" name="password" autocomplete="current-password" required>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" id="remember" type="checkbox" name="remember" value="1">
                    <label class="form-check-label small muted" for="remember">Ingat saya</label>
                </div>
                <button class="btn btn-forest w-100 py-2" type="submit">Masuk ke panel</button>
            </form>
            <a class="d-inline-block mt-4 text-decoration-none small" href="{{ route('home') }}">← Kembali ke halaman publik</a>
        </section>
    </main>
@endsection
