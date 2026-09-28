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
                    <form action="{{ route('holidays.update', $dataholidays->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        @auth
                            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                        @endauth
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="date_holiday" class="form-label">Tanggal Libur</label>
                                <input type="date" class="form-control" id="date_holiday" name="date_holiday"
                                    value="{{ old('date_holiday', $dataholidays->date_holiday) }}" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <input type="text" class="form-control" id="keterangan" name="keterangan"
                                    placeholder="Keterangan" value="{{ old('keterangan', $dataholidays->keterangan) }}"
                                    required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('holidays.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
