@extends('layouts.public')

@section('title', 'Data Hewan Peliharaan')

@section('content')
    <header class="hero">
        <div class="container position-relative" style="z-index: 1">
            <div class="hero-kicker mb-3">Cerita kecil, teman seumur hidup</div>
            <h1>Kenali sahabat berbulu dan bersisik kita.</h1>
            <p class="mt-4 mb-0">Temukan koleksi hewan peliharaan yang terdaftar di Sahabat Satwa, lengkap dengan jenis, usia, pemilik, dan spesiesnya.</p>
            <div class="hero-stats">
                <div class="hero-stat"><strong>{{ $totalHewan }}</strong><span>hewan terdaftar</span></div>
                <div class="hero-stat"><strong>{{ $totalJenis }}</strong><span>jenis hewan</span></div>
            </div>
            <a class="btn btn-forest mt-4 px-4 py-2" href="#koleksi">Jelajahi koleksi <span aria-hidden="true">↓</span></a>
        </div>
    </header>

    <section class="content-section" id="koleksi">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <div class="section-kicker mb-2">Koleksi terbaru</div>
                    <h2 class="h2 fw-bold mb-1">Teman-teman kita</h2>
                    <p class="muted mb-0">Beberapa hewan peliharaan yang baru ditambahkan.</p>
                </div>
                <span class="soft-badge">{{ $totalHewan }} profil tersedia</span>
            </div>

            @if ($hewans->isNotEmpty())
                <div class="row g-4">
                    @foreach ($hewans as $hewan)
                        <div class="col-sm-6 col-lg-4">
                            <article class="pet-card">
                                <a href="{{ route('public.hewan.show', $hewan) }}" aria-label="Lihat profil {{ $hewan->nama_hewan }}">
                                    <img
                                        class="pet-photo"
                                        src="{{ $hewan->gambar_url }}"
                                        alt="Foto {{ $hewan->nama_hewan }}"
                                    >
                                </a>
                                <div class="pet-card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="pet-type">{{ $hewan->jenis }}</span>
                                        <span class="small muted">ID HWN-{{ str_pad((string) $hewan->id, 4, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                    <h3 class="h4 fw-bold mb-1">{{ $hewan->nama_hewan }}</h3>
                                    <p class="muted mb-3">{{ $hewan->ras_spesies }}</p>
                                    <div class="d-flex justify-content-between small">
                                        <span><span class="muted">Usia</span> · {{ $hewan->usia }} tahun</span>
                                        <span><span class="muted">Pemilik</span> · {{ $hewan->pemilik }}</span>
                                    </div>
                                    <a class="d-inline-flex mt-3 fw-semibold text-decoration-none" href="{{ route('public.hewan.show', $hewan) }}">Lihat profil <span class="ms-2" aria-hidden="true">→</span></a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="panel p-5 text-center">
                    <img src="{{ asset('images/pet-placeholder.svg') }}" width="120" height="120" alt="" class="mb-3">
                    <h3 class="h5">Belum ada profil hewan</h3>
                    <p class="muted mb-0">Data hewan akan muncul di sini setelah ditambahkan oleh admin.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
