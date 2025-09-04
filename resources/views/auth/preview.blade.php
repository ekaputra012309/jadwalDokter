@extends('layouts.front')

@section('title', 'Jadwal')

@section('content')
    <style>
        .captureTarget {
            position: relative;
            overflow: hidden;
            width: 770px;
            margin: auto;
        }
    </style>

    <div class="captureTarget">
        <div class="bg-overlay-inside"></div>

        <div class="capture position-relative">
            <div class=" w-100">
                @php
                    $firstHeader = $headers->first();
                    $actualDate = $firstHeader?->tanggal;
                    $isHoliday = $firstHeader?->holiday == 1;
                    $isSunday = \Carbon\Carbon::parse($firstHeader?->tanggal)->isSunday();

                    $today = $actualDate ?? Carbon::today()->format('Y-m-d');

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

                                echo '<div class="d-flex justify-content-between mb-1 align-items-start">'; // Align top, not center

                                // Left: Doctor Info
                                echo '<div>';
                                echo '<div class="' . ($detail->info == 2 ? 'text-muted fs-6' : 'fw-bold fs-5') . '">';
                                echo '<span class="wrap-indent">' . $detail->dokter->nama_dokter . '</span>';
                                echo '</div>';
                                echo '<div class="fst-italic fs-6 text-teal fw-bold" style="opacity: 0.7; padding-left: 1.5rem">';
                                echo $detail->dokter->keterangan ?? '';
                                echo '</div>';
                                echo '</div>';

                                echo '<div class="text-end text-center jadwal-time-wrapper flex-shrink-0" style="padding-top: 0.2rem;">';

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
                                    $start = $detail->mulai
                                        ? \Carbon\Carbon::parse($detail->mulai)->format('H:i')
                                        : null;
                                    $end = $detail->selesai
                                        ? \Carbon\Carbon::parse($detail->selesai)->format('H:i')
                                        : null;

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

                @include('auth.front.isi')

            </div>
        </div> <!-- .capture -->
    </div>
    <!-- Floating Refresh Button -->
    <button class="btn btn-primary rounded-circle shadow-lg refresh-btn">
        <i class="fas fa-download"></i>
    </button>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        const formattedDate = @json(\Carbon\Carbon::parse($today)->translatedFormat('l, d F Y'));

        document.querySelector('.refresh-btn').addEventListener('click', function() {
            const captureElement = document.querySelector('.captureTarget');

            html2canvas(captureElement, {
                useCORS: true,
                allowTaint: false,
                backgroundColor: '#fff',
                scale: 2
            }).then(canvas => {
                canvas.toBlob(blob => {
                    if (!blob) {
                        console.error('Failed to create image blob.');
                        return;
                    }
                    const link = document.createElement('a');

                    // Use the formattedDate in filename, sanitize spaces with underscores or dashes if you want
                    const filename = `jadwal dokter ${formattedDate}.png`.replace(/[\s,]+/g, '_');

                    link.download = filename;
                    link.href = URL.createObjectURL(blob);
                    link.click();

                    setTimeout(() => URL.revokeObjectURL(link.href), 100);
                }, 'image/png');
            }).catch(err => {
                console.error('html2canvas error:', err);
            });
        });
    </script>
@endsection
