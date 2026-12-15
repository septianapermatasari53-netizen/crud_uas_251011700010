@extends('layouts.admin')

@section('title', 'Detail '.$hewan->nama_hewan)

@section('content')
    <div class="mb-4">
        <a class="text-decoration-none fw-semibold" href="{{ route('admin.hewans.index') }}">← Kembali ke data hewan</a>
    </div>
    <section class="panel p-4 p-lg-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <img class="detail-photo" src="{{ $hewan->gambar_url }}" alt="Foto {{ $hewan->nama_hewan }}">
            </div>
            <div class="col-lg-7">
                <div class="section-kicker">ID HWN-{{ str_pad((string) $hewan->id, 4, '0', STR_PAD_LEFT) }}</div>
                <h1 class="display-5 fw-bold mt-2">{{ $hewan->nama_hewan }}</h1>
                <span class="pet-type">{{ $hewan->jenis }}</span>
                <div class="row g-4 mt-3">
                    <div class="col-sm-6"><div class="small muted">Usia</div><strong>{{ $hewan->usia }} tahun</strong></div>
                    <div class="col-sm-6"><div class="small muted">Pemilik</div><strong>{{ $hewan->pemilik }}</strong></div>
                    <div class="col-sm-6"><div class="small muted">Ras / spesies</div><strong>{{ $hewan->ras_spesies }}</strong></div>
                    <div class="col-sm-6"><div class="small muted">Tanggal ditambahkan</div><strong>{{ $hewan->created_at->format('d M Y') }}</strong></div>
                </div>
                <a class="btn btn-forest mt-4" href="{{ route('admin.hewans.edit', $hewan) }}">Edit data</a>
            </div>
        </div>
    </section>
@endsection
