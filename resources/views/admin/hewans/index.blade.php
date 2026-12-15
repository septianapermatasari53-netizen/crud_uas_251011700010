@extends('layouts.admin')

@section('title', 'Data Hewan')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <div class="section-kicker mb-2">Panel pengelolaan</div>
            <h1 class="h2 fw-bold mb-1">Data hewan peliharaan</h1>
            <p class="muted mb-0">Kelola profil hewan yang tampil di halaman publik.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-forest" href="{{ route('admin.hewans.pdf') }}">Unduh laporan PDF</a>
            <a class="btn btn-forest" href="{{ route('admin.hewans.create') }}">+ Tambah hewan</a>
        </div>
    </div>

    <section class="panel">
        <div class="panel-heading d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h5 fw-bold mb-1">Daftar hewan</h2>
                <span class="small muted">Total {{ $hewans->count() }} data tersimpan</span>
            </div>
            <span class="soft-badge">DataTables</span>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table id="hewan-table" class="table admin-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nama hewan</th>
                            <th>Jenis</th>
                            <th>Usia</th>
                            <th>Pemilik</th>
                            <th>Ras / spesies</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($hewans as $hewan)
                            <tr>
                                <td>
                                    <img class="table-pet-photo" src="{{ $hewan->gambar_url }}" alt="Foto {{ $hewan->nama_hewan }}">
                                </td>
                                <td>
                                    <a class="fw-semibold text-decoration-none" href="{{ route('admin.hewans.show', $hewan) }}">{{ $hewan->nama_hewan }}</a>
                                    <div class="small muted">HWN-{{ str_pad((string) $hewan->id, 4, '0', STR_PAD_LEFT) }}</div>
                                </td>
                                <td><span class="soft-badge">{{ $hewan->jenis }}</span></td>
                                <td>{{ $hewan->usia }} th</td>
                                <td>{{ $hewan->pemilik }}</td>
                                <td>{{ $hewan->ras_spesies }}</td>
                                <td>
                                    <div class="d-flex justify-content-end gap-2">
                                        <a class="btn btn-sm btn-outline-forest" href="{{ route('admin.hewans.edit', $hewan) }}">Edit</a>
                                        <form action="{{ route('admin.hewans.destroy', $hewan) }}" method="POST" onsubmit="return confirm('Hapus data {{ $hewan->nama_hewan }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
