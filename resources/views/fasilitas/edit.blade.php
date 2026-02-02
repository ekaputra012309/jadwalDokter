@extends('layouts.app')

@section('title', $title)

@section('content')
    <h2>{{ $title }}</h2>

    <div class="row mt-4">
        <div class="col-12 col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Input {{ $title }} Baru</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('fasilitass.update', $datafasilitas->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        @auth
                            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                        @endauth
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="nama_fasilitas" class="form-label">Nama Fasilitas</label>
                                <input type="text" class="form-control" id="nama_fasilitas" name="nama_fasilitas"
                                    placeholder="Nama Fasilitas"
                                    value="{{ old('nama_fasilitas', $datafasilitas->nama_fasilitas) }}" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('fasilitass.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
