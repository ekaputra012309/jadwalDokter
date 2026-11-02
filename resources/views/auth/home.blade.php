@extends('layouts.front')

@section('title', 'Jadwal')

@section('content')

    <div class="d-flex flex-column min-vh-100">
        {{-- slider --}}
        <div id="carouselExampleControls" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">

                {{-- Jadwal Dokter --}}
                <div class="carousel-item active" data-type="jadwal">
                    <div class="bg-overlay-inside"></div>
                    <div class="capture position-relative">
                        <div class="w-100">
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
                                $rightPoli = ['U', 'Ak', 'KO', 'A', 'JP', 'RAD', 'Gk', 'drg', '-'];

                                function renderPoli($kodePolis, $grouped)
                                {
                                    foreach ($kodePolis as $kode) {
                                        if (!isset($grouped[$kode])) {
                                            continue;
                                        }

                                        $details = $grouped[$kode];
                                        $poliName =
                                            $details->first()->dokter->poli->nama_poli ?? 'Poli Tidak Diketahui';

                                        echo '<div class="card mb-0" style="border-radius: 0rem;">';
                                        echo '<div class="card-header p-1 text-bg-primary text-center fs-4" style="border-top-left-radius: 0rem; border-top-right-radius: 0rem;">' .
                                            $poliName .
                                            '</div>';

                                        echo '<div class="card-body p-2" >';
                                        foreach ($details as $detail) {
                                            $isWrapped = strlen($detail->dokter->nama_dokter) < 25;

                                            echo '<div class="d-flex justify-content-between mb-1 align-items-start">'; // Align top, not center

                                            // Left: Doctor Info
                                            echo '<div>';
                                            echo '<div class="' .
                                                ($detail->info == 2 ? 'text-muted fs-5' : 'fw-bold fs-5') .
                                                '">';
                                            echo '<span class="wrap-indent" >' .
                                                $detail->dokter->nama_dokter .
                                                '</span>';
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
                                                $timeDisplay = '';

                                                if ($detail->mulai && $detail->selesai) {
                                                    $start = \Carbon\Carbon::parse($detail->mulai)->format('H:i');
                                                    $end = \Carbon\Carbon::parse($detail->selesai)->format('H:i');

                                                    if ($start !== '00:00' || $end !== '00:00') {
                                                        // Show time only if at least one is not '00:00'
                                                        if ($start !== '00:00' && $end !== '00:00') {
                                                            $timeDisplay = $start . ' - ' . $end;
                                                        } elseif ($start !== '00:00') {
                                                            $timeDisplay = $start . ' - selesai';
                                                        } else {
                                                            $timeDisplay = $end;
                                                        }
                                                    }
                                                }

                                                // Output time if available
                                                if ($timeDisplay) {
                                                    echo '<div class="fw-bold">' . $timeDisplay . '</div>';
                                                } else {
                                                    // Always show "Perjanjian"
                                                    echo '<div class="fw-bold"> Perjanjian </div>';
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

                                                echo $timeDisplay
                                                    ? '<div class="fw-bold">' . $timeDisplay . '</div>'
                                                    : '';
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
                    </div>
                </div>

                {{-- Info Dokter (10 slide) --}}
                @foreach ($dokters as $index => $dokter)
                    <div class="carousel-item" data-type="info-dokter" data-index="{{ $index }}">
                        {{-- <img src="{{ asset('storage/' . $dokter->gambar) }}" class="d-block w-100" alt="dokter"> --}}
                        <div class="position-relative overflow-hidden">

                            {{-- Background container with blur + dark overlay --}}
                            <div class="carousel-bg-wrapper">
                                <div class="carousel-bg"
                                    style="background-image: url('{{ asset('storage/' . $dokter->gambar) }}');"></div>
                                <div class="carousel-overlay-dark"></div>
                            </div>

                            {{-- Foreground image (sharp) --}}
                            <div class="d-flex justify-content-center align-items-center w-100 vh-100 mt-auto"
                                style="z-index: 2; position: relative;">
                                <img src="{{ asset('storage/' . $dokter->gambar) }}"
                                    style="width: 100vw; height: auto; object-fit: cover; object-position: center;"
                                    alt="dokter">
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- Promo (4 slide) --}}
                @foreach ($promos as $index => $promo)
                    <div class="carousel-item" data-type="promo" data-index="{{ $index }}">
                        <div class="position-relative overflow-hidden">

                            {{-- 🎥 Check file type --}}
                            @php
                                $extension = strtolower(pathinfo($promo->gambar, PATHINFO_EXTENSION));
                                $isVideo = in_array($extension, ['mp4', 'mov', 'avi']);
                            @endphp

                            @if ($isVideo)
                                {{-- 🎥 VIDEO MODE --}}

                                {{-- Background container with blur + dark overlay --}}
                                <div class="carousel-bg-wrapper">
                                    <video class="carousel-bg-video" autoplay loop muted playsinline
                                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; filter: blur(20px) scale(1.1); transform: translate3d(0,0,0);">
                                        <source src="{{ asset('storage/' . $promo->gambar) }}"
                                            type="video/{{ $extension == 'mov' ? 'quicktime' : $extension }}">
                                    </video>
                                    <div class="carousel-overlay-dark"
                                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1;">
                                    </div>
                                </div>

                                {{-- Foreground video (sharp) --}}
                                <div class="d-flex justify-content-center align-items-center w-100 vh-100 mt-auto"
                                    style="z-index: 2; position: relative;">
                                    <video controls autoplay loop muted playsinline
                                        style="width: 100vw; height: auto; max-height: 100vh; object-fit: contain;">
                                        <source src="{{ asset('storage/' . $promo->gambar) }}"
                                            type="video/{{ $extension == 'mov' ? 'quicktime' : $extension }}">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                            @else
                                {{-- 📸 IMAGE MODE --}}

                                {{-- Background container with blur + dark overlay --}}
                                <div class="carousel-bg-wrapper">
                                    <div class="carousel-bg"
                                        style="background-image: url('{{ asset('storage/' . $promo->gambar) }}');"></div>
                                    <div class="carousel-overlay-dark"></div>
                                </div>

                                {{-- Foreground image (sharp) --}}
                                <div class="d-flex justify-content-center align-items-center w-100 vh-100 mt-auto"
                                    style="z-index: 2; position: relative;">
                                    <img src="{{ asset('storage/' . $promo->gambar) }}"
                                        style="width: 100vw; height: auto; object-fit: cover; object-position: center;"
                                        alt="Promo">
                                </div>
                            @endif

                        </div>
                    </div>
                @endforeach

                {{-- Info (2 slide) --}}
                @foreach ($infos as $index => $info)
                    <div class="carousel-item" data-type="info" data-index="{{ $index }}">
                        {{-- <img src="{{ asset('storage/' . $info->gambar) }}" class="d-block w-100" alt="info"> --}}
                        <div class="position-relative overflow-hidden">

                            {{-- Background container with blur + dark overlay --}}
                            <div class="carousel-bg-wrapper">
                                <div class="carousel-bg"
                                    style="background-image: url('{{ asset('storage/' . $info->gambar) }}');"></div>
                                <div class="carousel-overlay-dark"></div>
                            </div>

                            {{-- Foreground image (sharp) --}}
                            <div class="d-flex justify-content-center align-items-center w-100 vh-100 mt-auto"
                                style="z-index: 2; position: relative;">
                                <img src="{{ asset('storage/' . $info->gambar) }}"
                                    style="width: 100vw; height: auto; object-fit: cover; object-position: center;"
                                    alt="info">
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
        {{-- end slider --}}
    </div>

    <!-- Floating Refresh Button -->
    <button onclick="location.reload();" class="btn btn-primary rounded-circle shadow-lg refresh-btn">
        <i class="fas fa-sync-alt"></i>
    </button>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const carouselEl = document.getElementById("carouselExampleControls");
            if (!carouselEl) return;

            const carousel = bootstrap.Carousel.getOrCreateInstance(carouselEl, {
                interval: false,
                ride: false
            });

            const slides = Array.from(carouselEl.querySelectorAll('.carousel-item'));
            const jadwalIdx = slides.findIndex(s => s.dataset.type === 'jadwal');

            const infoDokter = slides.filter(s => s.dataset.type === 'info-dokter');
            const promos = slides.filter(s => s.dataset.type === 'promo');
            const infos = slides.filter(s => s.dataset.type === 'info');

            // Helper: kelompokkan tiap 2 slide, lalu sisipkan jadwal
            function makeGroupSeq(group, groupSize = 2) {
                const seq = [];
                for (let i = 0; i < group.length; i += groupSize) {
                    // ambil sebanyak groupSize slide
                    for (let j = 0; j < groupSize && (i + j) < group.length; j++) {
                        seq.push(slides.indexOf(group[i + j]));
                    }
                    // setelah group selesai, kembali ke jadwal
                    seq.push(jadwalIdx);
                }
                return seq;
            }

            // Bangun 1 full sequence
            let sequence = [];
            sequence.push(jadwalIdx);
            if ({{ $setslider->group_per_dokter }} > 0) {
                sequence = sequence.concat(makeGroupSeq(infoDokter, {{ $setslider->group_per_dokter }}));
            }

            if ({{ $setslider->group_per_promo }} > 0) {
                sequence = sequence.concat(makeGroupSeq(promos, {{ $setslider->group_per_promo }}));
            }

            if ({{ $setslider->group_per_info }} > 0) {
                sequence = sequence.concat(makeGroupSeq(infos, {{ $setslider->group_per_info }}));
            }

            // Loop terus (jadikan infinite loop)
            let pos = 0;

            function showNext() {
                const idx = sequence[pos];
                carousel.to(idx);

                // tentukan durasi berdasarkan jenis slide
                let delay = (idx === jadwalIdx) ? {{ $setslider->jadwal_time }} : {{ $setslider->other_time }};

                pos++;
                if (pos >= sequence.length) {
                    pos = 0; // ulang
                }
                setTimeout(showNext, delay);
            }

            // start
            showNext();
        });
    </script>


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
