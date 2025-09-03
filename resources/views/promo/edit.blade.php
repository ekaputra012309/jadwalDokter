@extends('layouts.app')

@section('title', 'Edit ' . $title)

@section('content')
    <h2>Edit {{ $title }}</h2>

    <div class="row mt-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Form Edit Promo</div>
                <div class="card-body">
                    <form action="{{ route('promo.update', $datapromo->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">

                        <!-- Tanggal -->
                        <div class="mb-3">
                            <label for="tgl_awal" class="form-label">Periode Tanggal</label>
                            <div class="input-group">
                                <input type="date" class="form-control" name="tgl_awal"
                                    value="{{ $datapromo->tgl_awal }}" required>
                                <span class="input-group-text">s/d</span>
                                <input type="date" class="form-control" name="tgl_akhir"
                                    value="{{ $datapromo->tgl_akhir }}" required>
                            </div>
                        </div>

                        <!-- Gambar -->
                        <div class="mb-3">
                            <label class="form-label">Gambar Sekarang</label><br>
                            <img src="{{ asset('storage/' . $datapromo->gambar) }}" alt="Current Image" width="200"
                                class="mb-2">
                            <input type="file" class="form-control" name="gambar">
                            <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar.</small>
                        </div>

                        <!-- Keterangan -->
                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <input type="text" class="form-control" name="keterangan"
                                value="{{ $datapromo->keterangan }}" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('promo.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
