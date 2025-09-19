@extends('layouts.app')

@section('title', $title)

@section('content')
    <h2>{{ $title }}</h2>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Edit {{ $title }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('dokter.update', $dokter->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        @auth
                            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                        @endauth

                        {{-- Row 1: Nama Dokter, Spesialis, Foto --}}
                        <div class="row mb-3">
                            {{-- Nama Dokter --}}
                            <div class="col-md-4">
                                <label for="nama_dokter" class="form-label">
                                    Nama Lengkap Dokter <span class="text-danger">*</span>
                                </label>
                                <input type="text" id="nama_dokter" name="nama_dokter"
                                    class="form-control @error('nama_dokter') is-invalid @enderror"
                                    value="{{ old('nama_dokter', $dokter->nama_dokter) }}" required>
                                @error('nama_dokter')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="nama_singkat" class="form-label">
                                    Nama Singkat Dokter
                                </label>
                                <input type="text" id="nama_singkat" name="nama_singkat"
                                    class="form-control @error('nama_singkat') is-invalid @enderror"
                                    value="{{ old('nama_singkat', $dokter->nama_singkat) }}">
                                @error('nama_singkat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Spesialis --}}
                            <div class="col-md-4">
                                <label for="poli_id" class="form-label">
                                    Spesialis <span class="text-danger">*</span>
                                </label>
                                <select name="poli_id" id="poli_id"
                                    class="form-control select2 @error('poli_id') is-invalid @enderror" required>
                                    <option value="">Pilih</option>
                                    @foreach ($datapoli as $dp)
                                        <option value="{{ $dp->id }}"
                                            {{ old('poli_id', $dokter->poli_id) == $dp->id ? 'selected' : '' }}>
                                            {{ $dp->nama_poli }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('poli_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Foto --}}
                            <div class="col-md-4">
                                <label for="foto" class="form-label">Foto</label><br>

                                @if ($dokter->foto && Storage::disk('public')->exists($dokter->foto))
                                    <img src="{{ asset('storage/' . $dokter->foto) }}" alt="Current Foto" width="200"
                                        class="mb-2 d-block rounded border">
                                @endif

                                <input type="file" id="foto" name="foto"
                                    class="form-control @error('foto') is-invalid @enderror" accept="image/*">
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah foto.</small>
                                @error('foto')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Row 2: Keterangan --}}
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea name="keterangan" id="keterangan" rows="2"
                                    class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $dokter->keterangan) }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex justify-content-start gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Update
                            </button>
                            <a href="{{ route('dokter.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
