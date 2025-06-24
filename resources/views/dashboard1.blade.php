@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex flex-column justify-content-center align-items-center">
        <h1 class="siaga">Jadwal Prakter Dokter</h1>
        <button class="btn btn-primary btn-xl mt-2 mb-4">
            <h1 class="mr-5 ml-5">Selasa , 17 Juni 2025</h1>
        </button>
    </div>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3" data-masonry='{"percentPosition": true}'>
        @foreach ($polis as $poli)
            <div class="col">
                <div class="card h-100">
                    <div class="card-header text-bg-primary">
                        {{ $poli->nama_poli }}
                    </div>
                    <div class="card-body">
                        @forelse ($poli->dokters as $dokter)
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <div class="fw-bold">{{ $dokter->nama_dokter }}</div>
                                    <div class="text-muted small" style="opacity: 0.7;">
                                        {{ $dokter->keterangan ?? '' }}
                                    </div>
                                </div>
                                <div class="text-end">
                                    @php
                                        $jadwal = $dokter->jadwals->first(); // Assuming only one per day
                                    @endphp

                                    @if ($jadwal && $jadwal->mulai)
                                        {{ \Carbon\Carbon::parse($jadwal->mulai)->format('H:i') }} -
                                        {{ $jadwal->selesai ? \Carbon\Carbon::parse($jadwal->selesai)->format('H:i') : 'selesai' }}
                                    @else
                                        <span class="text-danger">TIDAK PRAKTEK</span>
                                    @endif
                                </div>
                            </div>

                            @if (!$loop->last)
                                <hr class="my-2">
                            @endif
                        @empty
                            <div class="text-muted">Belum ada dokter di poli ini</div>
                        @endforelse
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
