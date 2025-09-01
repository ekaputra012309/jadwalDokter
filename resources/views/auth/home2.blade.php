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

                span.tidak.fw-bold.text-muted {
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

                $leftPoli = ['OT', 'PD', 'B', 'N', 'P'];
                $rightPoli = ['U', 'Ak', 'KO', 'A', 'JP', 'RAD', 'drg', '-'];

                function renderPoli($kodePolis, $grouped)
                {
                    foreach ($kodePolis as $kode) {
                        if (!isset($grouped[$kode])) {
                            continue;
                        }

                        $details = $grouped[$kode];
                        $poliName = $details->first()->dokter->poli->nama_poli ?? 'Poli Tidak Diketahui';

                        echo '<div class="card mb-0" style="border-radius: 0rem;">';
                        echo '<div class="card-header p-1 text-bg-primary text-center fs-4" style="border-top-left-radius: 0rem; border-top-right-radius: 0rem;">' .
                            $poliName .
                            '</div>';

                        echo '<div class="card-body p-2" >';
                        foreach ($details as $detail) {
                            $isWrapped = strlen($detail->dokter->nama_dokter) < 30;
                            $alignClass = $isWrapped ? 'align-items-center' : 'align-items-start';

                            echo '<div class="d-flex justify-content-between mb-1 ' . $alignClass . '">';
                            echo '<div>';
                            echo '<div class="' . ($detail->info == 2 ? 'text-muted fs-6' : 'fw-bold fs-5') . '">';
                            echo '<span class="wrap-indent">' . $detail->dokter->nama_dokter . '</span>';
                            echo '</div>';
                            echo '<div class="fst-italic fs-6 text-teal fw-bold" style="opacity: 0.7; padding-left: 1.5rem">' .
                                ($detail->dokter->keterangan ?? '') .
                                '</div>';
                            echo '</div>';

                            echo '<div class="text-end text-center jadwal-time-wrapper flex-shrink-0">';

                            if ($detail->info == 2) {
                                // Tidak praktek
                                echo '<span class="tidak fw-bold text-muted"> - </span>';
                            } elseif ($detail->info == 1) {
                                // Praktek by appointment
                                if ($detail->mulai && $detail->selesai) {
                                    $start = \Carbon\Carbon::parse($detail->mulai)->format('H:i');
                                    $end = \Carbon\Carbon::parse($detail->selesai)->format('H:i');
                                    $timeDisplay = '';

                                    if ((!$start || $start === '00:00') && (!$end || $end === '00:00')) {
                                        // Both missing or zero → show nothing
                                        $timeDisplay = '';
                                    } elseif ($start && $start !== '00:00' && (!$end || $end === '00:00')) {
                                        // End missing or zero → show "start - selesai"
                                        $timeDisplay = $start . ' - selesai';
                                    } elseif ((!$start || $start === '00:00') && $end && $end !== '00:00') {
                                        // Start missing or zero → show only end
                                        $timeDisplay = $end;
                                    } elseif ($start && $start !== '00:00' && $end && $end !== '00:00') {
                                        // Both valid
                                        $timeDisplay = $start . ' - ' . $end;
                                    }

                                    echo $timeDisplay ? '<div class="fw-bold">' . $timeDisplay . '</div>' : '';
                                    echo '<div class="fw-bold">( Perjanjian )</div>';
                                } else {
                                    echo '<div class="fw-bold">Perjanjian</div>';
                                }
                            } else {
                                // Normal praktek
                                $start = $detail->mulai ? \Carbon\Carbon::parse($detail->mulai)->format('H:i') : null;
                                $end = $detail->selesai ? \Carbon\Carbon::parse($detail->selesai)->format('H:i') : null;

                                $timeDisplay = '';

                                if ((!$start || $start === '00:00') && (!$end || $end === '00:00')) {
                                    $timeDisplay = '';
                                } elseif ($start && $start !== '00:00' && (!$end || $end === '00:00')) {
                                    $timeDisplay = $start . ' - selesai';
                                } elseif ((!$start || $start === '00:00') && $end && $end !== '00:00') {
                                    $timeDisplay = $end;
                                } elseif ($start && $start !== '00:00' && $end && $end !== '00:00') {
                                    $timeDisplay = $start . ' - ' . $end;
                                }

                                echo $timeDisplay ? '<div class="fw-bold">' . $timeDisplay . '</div>' : '';
                            }

                            echo '</div>'; // End time
                            echo '</div>'; // End d-flex
                        }

                        echo '</div></div>'; // End card
                    }
                }
            @endphp

            <div class="d-flex flex-column justify-content-center align-items-center">
                <div class="text-center mb-2">
                    <img src="{{ asset('img/logors.png') }}" alt="logo rs">
                </div>

                <h1 class="fw-bold">
                    @if ($clinicPrefix)
                        <span class="siaga">{{ $clinicPrefix }}</span>
                        <span class="siaga2">Clinic</span>
                        {{-- @else --}}
                        {{-- <span class="siaga3">Jadwal Praktek Dokter</span> --}}
                    @endif
                </h1>

                <div class="card text-bg-primary text-white mb-1 {{ $singleColumn ? 'w-100' : '' }}">
                    <div class="card-body text-center py-1">
                        <h3 class="m-0"><span class="#">Jadwal Praktek Dokter</span>
                            {{ \Carbon\Carbon::parse($today)->translatedFormat('l, d F Y') }}</h3>
                    </div>
                </div>
            </div>

            <div class="jadwal-font-wrapper mt-0">
                @if ($grouped->isEmpty())
                    <div class="d-flex justify-content-center align-items-center" style="min-height: 200px;">
                        <button class="btn btn-primary">
                            <h1 class="text-white">Jadwal belum tersedia di sistem</h1>
                        </button>
                    </div>
                @else
                    @if ($singleColumn)
                        {{-- Single-column layout for holiday or Sunday --}}
                        <div class="row row-cols-1 mt-4" data-masonry='{"percentPosition": true}'>
                            @foreach ($grouped as $poliId => $details)
                                @php
                                    $firstDetail = $details->first();
                                    $poliName = $firstDetail?->dokter?->poli?->nama_poli ?? 'Poli Tidak Diketahui';
                                @endphp

                                <div class="col d-flex justify-content-center">
                                    <div class="card h-100 overflow-hidden m-2"
                                        style="border-radius: 1rem; width: 100%; max-width: 700px;">
                                        <div class="card-header p-2 text-center fw-bold text-primary fs-4">
                                            {{ $poliName }}
                                        </div>
                                        <div class="card-body p-2 text-bg-primary fs-4">
                                            @foreach ($details as $detail)
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <div>
                                                        <div
                                                            class="{{ $detail->info == 2 ? 'text-muted fs-5' : 'fw-bold fs-4' }}">
                                                            <span class="wrap-indent">
                                                                {{ $detail->dokter->nama_dokter }}
                                                            </span>
                                                        </div>

                                                        <div class="fst-italic fs-5 text-teal fw-bold"
                                                            style="opacity: 0.7; padding-left: 1.5rem">
                                                            {{ $detail->dokter->keterangan ?? '' }}
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="text-end text-center fw-bold jadwal-time-wrapper flex-shrink-0">
                                                        @if ($detail->info == 2)
                                                            <span class="tidak text-muted"> - EK</span>
                                                        @elseif ($detail->info == 1)
                                                            @php
                                                                $start = $detail->mulai
                                                                    ? \Carbon\Carbon::parse($detail->mulai)->format(
                                                                        'H:i',
                                                                    )
                                                                    : null;
                                                                $end = $detail->selesai
                                                                    ? \Carbon\Carbon::parse($detail->selesai)->format(
                                                                        'H:i',
                                                                    )
                                                                    : null;
                                                                $isStartValid = $start && $start !== '00:00';
                                                                $isEndValid = $end && $end !== '00:00';
                                                            @endphp

                                                            @if ($isStartValid || $isEndValid)
                                                                <div>
                                                                    {{ $isStartValid ? $start : '' }}
                                                                    {{ $isStartValid && $isEndValid ? ' - ' : '' }}
                                                                    {{ $isEndValid ? $end : '' }}
                                                                </div>
                                                            @endif
                                                            <div>( Perjanjian )</div>
                                                        @else
                                                            @php
                                                                $start = $detail->mulai
                                                                    ? \Carbon\Carbon::parse($detail->mulai)->format(
                                                                        'H:i',
                                                                    )
                                                                    : null;
                                                                $end = $detail->selesai
                                                                    ? \Carbon\Carbon::parse($detail->selesai)->format(
                                                                        'H:i',
                                                                    )
                                                                    : null;
                                                                $isStartValid = $start && $start !== '00:00';
                                                                $isEndValid = $end && $end !== '00:00';
                                                            @endphp

                                                            @if (!$isStartValid && !$isEndValid)
                                                                {{-- No time to show --}}
                                                            @elseif ($isStartValid && !$isEndValid)
                                                                {{ $start }} - selesai
                                                            @elseif (!$isStartValid && $isEndValid)
                                                                {{ $end }}
                                                            @else
                                                                {{ $start }} - {{ $end }}
                                                            @endif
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
                <div class="text-center mt-4" style="font-size: 1rem">
                    <h6 class="text-primary">
                        Jadwal sewaktu-waktu dapat berubah
                        Hubungi kami
                        <span class="btn text-white fw-bold" style="background-color: #25D366;">
                            PENDAFTARAN <i class="fab fa-whatsapp"></i> 0811-8996-586
                        </span>
                    </h6>
                </div>

                <div class="card shadow text-bg-primary" style="max-width: 100%; border-radius: 1rem;">
                    <div class="card-body d-flex flex-column flex-md-row align-items-center justify-content-center gap-3 px-4 py-3"
                        style="font-size: 1.2rem;">
                        <span class="d-flex align-items-center gap-2">
                            <i class="fas fa-phone-alt"></i> 021-7972750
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

    <script>
        const TIMEZONE_OFFSET = 7 * 60 * 60 * 1000; // UTC+7 in ms

        function scheduleRefresh() {
            const now = new Date();
            const utc = now.getTime() + (now.getTimezoneOffset() * 60000);
            const localTime = new Date(utc + TIMEZONE_OFFSET);

            // Set target time to 00:05:00 (UTC+7)
            const targetTime = new Date(localTime);
            targetTime.setHours(0, 5, 0, 0); // HH:MM:SS:MS

            if (localTime > targetTime) {
                // If it's past 00:05 today, set for tomorrow
                targetTime.setDate(targetTime.getDate() + 1);
            }

            const timeUntilRefresh = targetTime.getTime() - localTime.getTime();

            console.log("Next auto-refresh in:", timeUntilRefresh / 1000, "seconds");

            setTimeout(() => {
                location.reload();
            }, timeUntilRefresh);
        }

        // Schedule it
        scheduleRefresh();
    </script>

@endsection
