@extends('layouts.admin')

@section('title', $hewan->exists ? 'Edit Hewan' : 'Tambah Hewan')

@section('content')
    <div class="mb-4">
        <a class="text-decoration-none fw-semibold" href="{{ route('admin.hewans.index') }}">← Kembali ke data hewan</a>
        <div class="section-kicker mt-4 mb-2">Formulir data</div>
        <h1 class="h2 fw-bold mb-1">{{ $hewan->exists ? 'Edit profil hewan' : 'Tambah hewan baru' }}</h1>
        <p class="muted mb-0">Lengkapi semua informasi hewan peliharaan.</p>
    </div>

    <section class="panel">
        <div class="panel-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data yang dimasukkan.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if ($method !== 'POST')
                    @method($method)
                @endif
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="nama_hewan">Nama hewan <span class="text-danger">*</span></label>
                        <input class="form-control @error('nama_hewan') is-invalid @enderror" id="nama_hewan" name="nama_hewan" value="{{ old('nama_hewan', $hewan->nama_hewan) }}" maxlength="100" required>
                        @error('nama_hewan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="jenis">Jenis <span class="text-danger">*</span></label>
                        <select class="form-select @error('jenis') is-invalid @enderror" id="jenis" name="jenis" required>
                            <option value="">Pilih jenis hewan</option>
                            @foreach (['Mamalia', 'Aves', 'Reptil', 'Ikan', 'Amfibi', 'Lainnya'] as $jenis)
                                <option value="{{ $jenis }}" @selected(old('jenis', $hewan->jenis) === $jenis)>{{ $jenis }}</option>
                            @endforeach
                        </select>
                        @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="usia">Usia (tahun) <span class="text-danger">*</span></label>
                        <input class="form-control @error('usia') is-invalid @enderror" id="usia" type="number" name="usia" value="{{ old('usia', $hewan->usia) }}" min="0" max="100" required>
                        @error('usia')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="pemilik">Nama pemilik <span class="text-danger">*</span></label>
                        <input class="form-control @error('pemilik') is-invalid @enderror" id="pemilik" name="pemilik" value="{{ old('pemilik', $hewan->pemilik) }}" maxlength="100" required>
                        @error('pemilik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="ras_spesies">Ras / spesies <span class="text-danger">*</span></label>
                        <input class="form-control @error('ras_spesies') is-invalid @enderror" id="ras_spesies" name="ras_spesies" value="{{ old('ras_spesies', $hewan->ras_spesies) }}" maxlength="100" required>
                        @error('ras_spesies')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="gambar">Gambar hewan @unless($hewan->exists)<span class="text-danger">*</span>@endunless</label>
                        <input class="form-control @error('gambar') is-invalid @enderror" id="gambar" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp" @required(!$hewan->exists)>
                        <div class="form-text">JPG, PNG, atau WebP. Maksimal 2 MB.@if($hewan->exists) Kosongkan jika tidak ingin mengganti gambar.@endif</div>
                        @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    @if ($hewan->gambar)
                        <div class="col-12">
                            <div class="small muted mb-2">Gambar saat ini</div>
                            <img class="table-pet-photo" style="width: 7rem; height: 7rem" src="{{ $hewan->gambar_url }}" alt="Gambar {{ $hewan->nama_hewan }}">
                        </div>
                    @endif
                    <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                        <button class="btn btn-forest px-4" type="submit">{{ $hewan->exists ? 'Simpan perubahan' : 'Simpan data' }}</button>
                        <a class="btn btn-outline-secondary px-4" href="{{ route('admin.hewans.index') }}">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection
