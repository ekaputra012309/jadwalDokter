@extends('layouts.front')

@section('title', 'Jadwal')

@section('content')
    @push('styles')
        <style>
            @media (min-width: 1204px) {
                .jadwal-time-wrapper {
                    width: 200px !important;
                }

                .jadwal-font-wrapper .fs-5 {
                    font-size: 1.5rem !important;
                }

                .jadwal-font-wrapper .fs-4 {
                    font-size: 1.6rem !important;
                }

                .jadwal-font-wrapper .card-header,
                .jadwal-font-wrapper .card-body {
                    font-size: inherit;
                }

                .jadwal-font-wrapper .text-muted {
                    font-size: 1.2rem;
                }

                .jadwal-font-wrapper .text-end,
                .jadwal-font-wrapper .text-center {
                    font-size: 1.5rem;
                }
            }
        </style>
    @endpush

    <div class="capture position-relative">
        <div class="bg-overlay-inside"></div>

        @php
            $firstHeader = $headers->first();
            $isHoliday = $firstHeader?->holiday == 1;
            $isSunday = \Carbon\Carbon::parse($today)->isSunday();

            if ($isHoliday || ($isHoliday && $isSunday)) {
                $clinicPrefix = 'Holiday';
            } elseif ($isSunday) {
                $clinicPrefix = 'Sunday';
            } else {
                $clinicPrefix = null;
            }

            $titleText = $clinicPrefix ? "$clinicPrefix Clinic" : 'Jadwal Praktek Dokter';
            $singleColumn = $isHoliday || $isSunday;

            $grouped = collect($headers)->flatMap(fn($h) => $h->details)->groupBy('poli_id');
        @endphp

        <div class="d-flex flex-column justify-content-center align-items-center">
            <h1 class="fw-bold">
                @if ($clinicPrefix)
                    <span class="siaga">{{ $clinicPrefix }}</span>
                    <span class="siaga2">Clinic</span>
                @else
                    <span class="siaga3">Jadwal Praktek Dokter</span>
                @endif
            </h1>

            <div class="card text-bg-primary text-white mb-4 mt-2 {{ $singleColumn ? 'w-100' : '' }}">
                <div class="card-body text-center py-3">
                    <h1 class="m-0">{{ \Carbon\Carbon::parse($today)->translatedFormat('l, d F Y') }}</h1>
                </div>
            </div>
        </div>

        <div class="jadwal-font-wrapper">
            @if ($singleColumn)
                {{-- Single-column layout for holiday or Sunday --}}
                <div class="row row-cols-1">
                    @foreach ($grouped as $poliId => $details)
                        @php
                            $firstDetail = $details->first();
                            $poliName = $firstDetail?->dokter?->poli?->nama_poli ?? 'Poli Tidak Diketahui';
                        @endphp

                        <div class="col mb-3 d-flex justify-content-center">
                            <div class="card h-100 overflow-hidden"
                                style="border-radius: 1rem; width: 100%; max-width: 700px;">
                                <div class="card-header text-center fw-bold text-primary fs-4">
                                    {{ $poliName }}
                                </div>
                                <div class="card-body text-bg-primary">
                                    @foreach ($details as $detail)
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div>
                                                <div class="{{ $detail->info == 2 ? 'text-muted' : 'fw-bold' }} fs-5">
                                                    {{ $detail->dokter->nama_dokter }}
                                                </div>
                                                <div class="text-muted fs-5" style="opacity: 0.7;">
                                                    {{ $detail->dokter->keterangan ?? '' }}
                                                </div>
                                            </div>
                                            <div class="text-end text-center jadwal-time-wrapper">
                                                @if ($detail->info == 2)
                                                    <span class="fw-bold text-muted">TIDAK <br> PRAKTEK</span>
                                                @elseif ($detail->info == 1)
                                                    @if ($detail->mulai && $detail->selesai)
                                                        <div>{{ \Carbon\Carbon::parse($detail->mulai)->format('H:i') }} -
                                                            {{ \Carbon\Carbon::parse($detail->selesai)->format('H:i') }}
                                                        </div>
                                                        <div>( Perjanjian )</div>
                                                    @else
                                                        <div>Perjanjian</div>
                                                    @endif
                                                @else
                                                    {{ \Carbon\Carbon::parse($detail->mulai)->format('H:i') }} -
                                                    {{ $detail->selesai ? \Carbon\Carbon::parse($detail->selesai)->format('H:i') : 'selesai' }}
                                                @endif
                                            </div>
                                        </div>
                                        @if (!$loop->last)
                                            <hr class="my-2">
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                {{-- Masonry 3-column layout on normal days --}}
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3" data-masonry='{"percentPosition": true}'>
                    @foreach ($grouped as $poliId => $details)
                        @php
                            $firstDetail = $details->first();
                            $poliName = $firstDetail?->dokter?->poli?->nama_poli ?? 'Poli Tidak Diketahui';
                        @endphp

                        <div class="col">
                            <div class="card h-100 overflow-hidden" style="border-radius: 1rem;">
                                <div class="card-header text-bg-primary text-center fs-4">
                                    {{ $poliName }}
                                </div>
                                <div class="card-body">
                                    @foreach ($details as $detail)
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div>
                                                <div class="{{ $detail->info == 2 ? 'text-muted' : 'fw-bold' }} fs-5">
                                                    {{ $detail->dokter->nama_dokter }}
                                                </div>
                                                <div class="text-muted fs-5" style="opacity: 0.7;">
                                                    {{ $detail->dokter->keterangan ?? '' }}
                                                </div>
                                            </div>
                                            <div class="text-end text-center jadwal-time-wrapper">
                                                @if ($detail->info == 2)
                                                    <span class="fw-bold text-muted">TIDAK <br> PRAKTEK</span>
                                                @elseif ($detail->info == 1)
                                                    @if ($detail->mulai && $detail->selesai)
                                                        <div>{{ \Carbon\Carbon::parse($detail->mulai)->format('H:i') }} -
                                                            {{ \Carbon\Carbon::parse($detail->selesai)->format('H:i') }}
                                                        </div>
                                                        <div>( Perjanjian )</div>
                                                    @else
                                                        <div>Perjanjian</div>
                                                    @endif
                                                @else
                                                    {{ \Carbon\Carbon::parse($detail->mulai)->format('H:i') }} -
                                                    {{ $detail->selesai ? \Carbon\Carbon::parse($detail->selesai)->format('H:i') : 'selesai' }}
                                                @endif
                                            </div>
                                        </div>
                                        @if (!$loop->last)
                                            <hr class="my-2">
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="d-flex flex-column justify-content-center align-items-center">
            <div class="card mb-3 mt-3 shadow text-bg-primary" style="max-width: 100%; border-radius: 1rem;">
                <div class="card-body d-flex flex-column flex-md-row align-items-center justify-content-center gap-3 px-4 py-3"
                    style="font-size: 1.2rem;">
                    <span class="d-flex align-items-center gap-2">
                        <i class="fab fa-whatsapp"></i> 0811-8996-581
                    </span>
                    <span class="d-flex align-items-center gap-2">
                        <i class="fab fa-instagram"></i> @rssiagaraya
                    </span>
                    <span class="d-flex align-items-center gap-2">
                        <i class="fab fa-edge"></i> www.rsorthopedisiagaraya.co.id
                    </span>
                </div>
            </div>
        </div>
    </div> <!-- .capture -->

@endsection
