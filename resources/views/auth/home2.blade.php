@extends('layouts.front')

@section('title', 'Jadwal')

@section('content')
    @push('styles')
        <style>
            .jadwal-font-wrapper {
                font-family: 'Roboto', sans-serif;
            }

            @media (min-width: 1204px) {
                .jadwal-time-wrapper {
                    width: 300px !important;
                    flex: 0 0 300px !important;
                }

                span.tidak.fw-bold.text-danger {
                    font-size: 0.8rem !important;
                }

                .jadwal-font-wrapper .fs-5 {
                    font-size: 1.3rem !important;
                }

                .jadwal-font-wrapper .fs-4 {
                    font-size: 1.4rem !important;
                }

                .jadwal-font-wrapper .card-header,
                .jadwal-font-wrapper .card-body {
                    font-size: inherit;
                }

                .jadwal-font-wrapper .text-muted {
                    font-size: 1.1rem;
                }

                .jadwal-font-wrapper .text-end,
                .jadwal-font-wrapper .text-center {
                    font-size: 1.1rem;
                }
            }

            .refresh-btn {
                position: fixed;
                bottom: 20px;
                right: 20px;
                width: 60px;
                height: 60px;
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 1050;
                /* above everything */
                font-size: 1.5rem;
            }

            .row>* {
                padding-right: calc(var(--bs-gutter-x) * 0.1) !important;
                padding-left: calc(var(--bs-gutter-x) * 0.1) !important;
            }

            .text-teal {
                color: rgb(18, 178, 241) !important;
            }

            .wrap-indent {
                display: inline-block;
                text-indent: -1.5em;
                padding-left: 1.5em;
                line-height: 1.4;
            }
        </style>
    @endpush

    <div class="bg-overlay-inside"></div>

    <div class="capture position-relative">
        <div class=" w-100">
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

                $leftPoli = ['OT', 'PD', 'B', 'N', 'RAD', '-'];
                $rightPoli = ['JP', 'KO', 'A', 'P', 'U', 'Ak', 'drg'];

                function renderPoli($kodePolis, $grouped)
                {
                    foreach ($kodePolis as $kode) {
                        if (!isset($grouped[$kode])) {
                            continue;
                        }

                        $details = $grouped[$kode];
                        $poliName = $details->first()->dokter->poli->nama_poli ?? 'Poli Tidak Diketahui';

                        echo '<div class="card mb-1" style="border-radius: 1rem;">';
                        echo '<div class="card-header p-1 text-bg-primary text-center fs-4" style="border-top-left-radius: 1rem; border-top-right-radius: 1rem;">' .
                            $poliName .
                            '</div>';

                        echo '<div class="card-body p-2">';
                        foreach ($details as $detail) {
                            echo '<div class="d-flex justify-content-between align-items-start mb-1">';
                            echo '<div>';
                            echo '<div class="' . ($detail->info == 2 ? 'text-muted fs-6' : 'fw-bold fs-5') . '">';
                            echo '<span class="wrap-indent">' . $detail->dokter->nama_dokter . '</span>';
                            echo '</div>';
                            echo '<div class="fst-italic fs-6 text-teal fw-bold" style="opacity: 0.7;">' .
                                ($detail->dokter->keterangan ?? '') .
                                '</div>';
                            echo '</div>';

                            echo '<div class="text-end text-center jadwal-time-wrapper flex-shrink-0">';
                            if ($detail->info == 2) {
                                echo '<span class="tidak fw-bold text-danger">TIDAK PRAKTEK</span>';
                            } elseif ($detail->info == 1) {
                                if ($detail->mulai && $detail->selesai) {
                                    echo '<div>' .
                                        \Carbon\Carbon::parse($detail->mulai)->format('H:i') .
                                        ' - ' .
                                        \Carbon\Carbon::parse($detail->selesai)->format('H:i') .
                                        '</div>';
                                    echo '<div>( Perjanjian )</div>';
                                } else {
                                    echo '<div>Perjanjian</div>';
                                }
                            } else {
                                echo \Carbon\Carbon::parse($detail->mulai)->format('H:i') .
                                    ' - ' .
                                    (\Carbon\Carbon::parse($detail->selesai)->format('H:i') ?? 'selesai');
                            }
                            echo '</div>'; // End time
                            echo '</div>'; // End d-flex
                        }
                        echo '</div></div>'; // End card

                        // ✅ Insert WhatsApp box after 'drg' poli
                        if ($kode === 'drg') {
                            echo '
                                <div class="row justify-content-end me-0">
                                    <div class="col-6">
                                        <div class="card shadow border-0 mt-2" style="border-radius: 1rem;">
                                            <div class="card-body text-center p-2">
                                                <div class="fw-bold text-bg-primary py-1 rounded" style="font-size: 0.9rem;">
                                                    Hubungi Kami
                                                </div>
                                                <a href="https://wa.me/628118996586" target="_blank" style="text-decoration: none;">
                                                    <div class="d-flex align-items-center mt-2 px-2 py-2 rounded" style="background-color: #25D366;">
                                                        <img src="https://img.icons8.com/color/48/000000/whatsapp--v1.png" width="32" height="32" alt="WhatsApp" />
                                                        <div class="ms-2 text-start text-white">
                                                            <div class="fw-bold" style="line-height: 1;">PENDAFTARAN</div>
                                                            <div class="fw-bold" style="line-height: 1;">0811-8996-586</div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            ';
                        }
                    }
                }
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

                <div class="card text-bg-primary text-white mb-1 {{ $singleColumn ? 'w-100' : '' }}">
                    <div class="card-body text-center py-3">
                        <h3 class="m-0">{{ \Carbon\Carbon::parse($today)->translatedFormat('l, d F Y') }}</h3>
                    </div>
                </div>
            </div>

            <div class="jadwal-font-wrapper">
                @if ($grouped->isEmpty())
                    <div class="d-flex justify-content-center align-items-center" style="min-height: 200px;">
                        <button class="btn btn-primary">
                            <h1 class="text-white">Jadwal belum tersedia di sistem</h1>
                        </button>
                    </div>
                @else
                    @if ($singleColumn)
                        {{-- Single-column layout for holiday or Sunday --}}
                        <div class="row row-cols-1" data-masonry='{"percentPosition": true}'>
                            @foreach ($grouped as $poliId => $details)
                                @php
                                    $firstDetail = $details->first();
                                    $poliName = $firstDetail?->dokter?->poli?->nama_poli ?? 'Poli Tidak Diketahui';
                                @endphp

                                <div class="col d-flex justify-content-center">
                                    <div class="card h-100 overflow-hidden"
                                        style="border-radius: 1rem; width: 100%; max-width: 700px;">
                                        <div class="card-header p-1 text-center fw-bold text-primary fs-4">
                                            {{ $poliName }}
                                        </div>
                                        <div class="card-body p-2 text-bg-primary">
                                            @foreach ($details as $detail)
                                                <div class="d-flex justify-content-between align-items-start mb-1">
                                                    <div>
                                                        <div
                                                            class="{{ $detail->info == 2 ? 'text-muted fs-6' : 'fw-bold fs-5' }}">
                                                            <span class="wrap-indent">
                                                                {{ $detail->dokter->nama_dokter }}
                                                            </span>
                                                        </div>

                                                        <div class="fst-italic fs-6 text-teal fw-bold"
                                                            style="opacity: 0.7;">
                                                            {{ $detail->dokter->keterangan ?? '' }}
                                                        </div>
                                                    </div>
                                                    <div class="text-end text-center jadwal-time-wrapper flex-shrink-0">

                                                        @if ($detail->info == 2)
                                                            <span class="tidak fw-bold text-danger ">TIDAK PRAKTEK</span>
                                                        @elseif ($detail->info == 1)
                                                            @if ($detail->mulai && $detail->selesai)
                                                                <div>
                                                                    {{ \Carbon\Carbon::parse($detail->mulai)->format('H:i') }}
                                                                    -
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
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        {{-- Two-column masonry layout on normal days --}}
                        <div class="row">
                            <div class="col-md-6">
                                @php renderPoli($leftPoli, $grouped); @endphp
                            </div>
                            <div class="col-md-6">
                                @php renderPoli($rightPoli, $grouped); @endphp
                            </div>
                        </div>
                    @endif
                @endif
            </div>

            <div class="d-flex flex-column justify-content-center align-items-center">
                <div class="text-center mt-1" style="font-size: 1rem">
                    <h5 class="text-primary">
                        *jadwal sewaktu-waktu dapat berubah, <br>
                        silahkan hubungi pendaftaran melalui link berikut
                    </h5>
                </div>

                <div class="card shadow text-bg-primary" style="max-width: 100%; border-radius: 1rem;">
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
        </div>
    </div> <!-- .capture -->

    <!-- Floating Refresh Button -->
    <button onclick="location.reload();" class="btn btn-primary rounded-circle shadow-lg refresh-btn">
        <i class="fas fa-sync-alt"></i>
    </button>

@endsection
