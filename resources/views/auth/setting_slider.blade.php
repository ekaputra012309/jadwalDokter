@extends('layouts.app')

@section('title', $title)

@section('content')
    <h2>{{ $title }}</h2>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{ $title }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('slider.update', $dataslider->id) }}" method="POST"
                        class="row g-3 align-items-center">
                        @csrf
                        @method('PUT')

                        @auth
                            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                        @endauth

                        {{-- Jadwal Time --}}
                        <div class="col-md-2">
                            <label for="jadwal_time" class="form-label">Jadwal Interval (ms)</label>
                            <input type="number" id="jadwal_time" name="jadwal_time"
                                class="form-control @error('jadwal_time') is-invalid @enderror"
                                value="{{ old('jadwal_time', $dataslider->jadwal_time) }}" required>
                            @error('jadwal_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Other Time --}}
                        <div class="col-md-2">
                            <label for="other_time" class="form-label">Other Interval (ms)</label>
                            <input type="number" id="other_time" name="other_time"
                                class="form-control @error('other_time') is-invalid @enderror"
                                value="{{ old('other_time', $dataslider->other_time) }}" required>
                            @error('other_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Group per Dokter --}}
                        <div class="col-md-2">
                            <label for="group_per_dokter" class="form-label">Group per Dokter</label>
                            <input type="number" id="group_per_dokter" name="group_per_dokter"
                                class="form-control @error('group_per_dokter') is-invalid @enderror"
                                value="{{ old('group_per_dokter', $dataslider->group_per_dokter) }}" required>
                            @error('group_per_dokter')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Group per Promo --}}
                        <div class="col-md-2">
                            <label for="group_per_promo" class="form-label">Group per Promo</label>
                            <input type="number" id="group_per_promo" name="group_per_promo"
                                class="form-control @error('group_per_promo') is-invalid @enderror"
                                value="{{ old('group_per_promo', $dataslider->group_per_promo) }}" required>
                            @error('group_per_promo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Group per Info --}}
                        <div class="col-md-2">
                            <label for="group_per_info" class="form-label">Group per Info</label>
                            <input type="number" id="group_per_info" name="group_per_info"
                                class="form-control @error('group_per_info') is-invalid @enderror"
                                value="{{ old('group_per_info', $dataslider->group_per_info) }}" required>
                            @error('group_per_info')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Buttons --}}
                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
