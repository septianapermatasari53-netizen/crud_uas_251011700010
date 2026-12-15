@extends('layouts.public')

@section('title', $hewan->nama_hewan)

@section('content')
    <main class="content-section">
        <div class="container">
            <a class="text-decoration-none fw-semibold" href="{{ route('home') }}">← Kembali ke koleksi</a>
            <div class="row g-5 align-items-center mt-2">
                <div class="col-lg-6">
                    <img
                        class="detail-photo"
                        src="{{ $hewan->gambar_url }}"
                        alt="Foto {{ $hewan->nama_hewan }}"
                    >
                </div>
                <div class="col-lg-6">
                    <span class="pet-type mb-3">{{ $hewan->jenis }}</span>
                    <div class="section-kicker mt-4">Profil hewan · HWN-{{ str_pad((string) $hewan->id, 4, '0', STR_PAD_LEFT) }}</div>
                    <h1 class="display-4 fw-bold mt-2">{{ $hewan->nama_hewan }}</h1>
                    <p class="fs-5 muted">{{ $hewan->ras_spesies }}</p>
                    <div class="panel mt-4 p-4">
                        <div class="row g-4">
                            <div class="col-6"><div class="small muted">Usia</div><strong>{{ $hewan->usia }} tahun</strong></div>
                            <div class="col-6"><div class="small muted">Pemilik</div><strong>{{ $hewan->pemilik }}</strong></div>
                            <div class="col-6"><div class="small muted">Jenis</div><strong>{{ $hewan->jenis }}</strong></div>
                            <div class="col-6"><div class="small muted">Terdaftar</div><strong>{{ $hewan->created_at->format('d M Y') }}</strong></div>
                        </div>
                    </div>
                    <p class="muted small mt-3 mb-0">Data profil ini ditampilkan untuk keperluan informasi Sahabat Satwa.</p>
                </div>
            </div>
        </div>
    </main>
@endsection
