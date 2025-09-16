@extends('layouts.front')

@section('title', 'Jadwal')

@section('content')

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
                $rightPoli = ['U', 'Ak', 'KO', 'A', 'JP', 'RAD', 'AN', 'drg', '-'];

                function renderPoli($kodePolis, $grouped)
                {
                    foreach ($kodePolis as $kode) {
                        if (!isset($grouped[$kode])) {
                            continue;
                        }

                        $details = $grouped[$kode];
                        $poliName = $details->first()->dokter->poli->nama_poli ?? 'Poli Tidak Diketahui';

                        echo '<div class="card mb-0" style="border-radius: 0rem;">';
                        echo '<div class="card-header p-0 text-bg-primary text-center fs-4" style="border-top-left-radius: 0rem; border-top-right-radius: 0rem;">' .
                            $poliName .
                            '</div>';

                        echo '<div class="card-body p-1" >';
                        foreach ($details as $detail) {
                            $isWrapped = strlen($detail->dokter->nama_dokter) < 25;

                            echo '<div class="mb-0">'; // Use block layout with margin-bottom

                            // Doctor Name - Full Width, No Wrap
                            echo '<div class="' .
                                ($detail->info == 2 ? 'text-muted fs-5' : 'fw-bold fs-5') .
                                '" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">';
                            echo $detail->dokter->nama_dokter;
                            echo '</div>';

                            // Keterangan - italic and indented
                            echo '<div class="fst-italic fs-6 text-teal fw-bold" style="opacity: 0.7; padding-left: 1.5rem">';
                            echo $detail->dokter->keterangan ?? '';
                            echo '</div>';

                            // Time Wrapper - below keterangan
                            echo '<div class="text-start jadwal-time-wrapper mt-0">';

                            if ($detail->info == 2) {
                                echo '<span class="tidak fw-bold text-muted d-none"> - </span>';
                            } elseif ($detail->info == 1) {
                                $timeDisplay = '';

                                if ($detail->mulai && $detail->selesai) {
                                    $start = \Carbon\Carbon::parse($detail->mulai)->format('H:i');
                                    $end = \Carbon\Carbon::parse($detail->selesai)->format('H:i');

                                    if ($start !== '00:00' || $end !== '00:00') {
                                        if ($start !== '00:00' && $end !== '00:00') {
                                            $timeDisplay = $start . ' - ' . $end;
                                        } elseif ($start !== '00:00') {
                                            $timeDisplay = $start . ' - selesai';
                                        } else {
                                            $timeDisplay = $end;
                                        }
                                    }
                                }

                                echo $timeDisplay
                                    ? '<div class="fw-bold px-4"> <i class="far fa-clock"></i> ' .
                                        $timeDisplay .
                                        '</div>'
                                    : '<div class="fw-bold px-4"> Perjanjian </div>';
                            } else {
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

                                echo $timeDisplay
                                    ? '<div class="fw-bold px-4"> <i class="far fa-clock"></i> ' .
                                        $timeDisplay .
                                        '</div>'
                                    : '';
                            }

                            echo '</div>'; // End time wrapper
                            echo '</div>'; // End mb-3
                        }

                        echo '</div></div>'; // End card
                    }
                }
            @endphp

            @include('auth.front.isi')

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
