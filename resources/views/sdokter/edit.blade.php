@extends('layouts.app')

@section('title', 'Edit ' . $title)

@section('content')
    <h2>Edit {{ $title }}</h2>

    <div class="row mt-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Form Edit sdokter</div>
                <div class="card-body">
                    <form action="{{ route('sdokter.update', $datasdokter->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">

                        <!-- Gambar -->
                        <div class="mb-3">
                            <label class="form-label">Gambar Sekarang</label><br>
                            <img src="{{ asset('storage/' . $datasdokter->gambar) }}" alt="Current Image" width="200"
                                class="mb-2">
                            <input type="file" class="form-control" name="gambar">
                            <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar.</small>
                        </div>

                        <!-- Keterangan -->
                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <input type="text" class="form-control" name="keterangan"
                                value="{{ $datasdokter->keterangan }}">
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('sdokter.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
