<div class="d-flex flex-column justify-content-center align-items-center">
    <div class="text-center mb-0">
        <img src="{{ asset($clinicPrefix ? 'img/logors2.png' : 'img/logors.png') }}" alt="logo rs">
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
            <h3 class="m-0"><span class="#">Jadwal Praktek Dokter : </span>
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
                                    <div class="d-flex justify-content-between align-items-top mb-3">
                                        <div class="d-flex align-items-start">
                                            {{-- ✅ Doctor Photo --}}
                                            <img src="{{ $detail->dokter->foto && Storage::disk('public')->exists($detail->dokter->foto)
                                                ? asset('storage/' . $detail->dokter->foto)
                                                : asset('storage/foto/dokter.png') }}"
                                                alt="Foto Dokter" width="50" height="50"
                                                class="rounded-circle me-3" style="object-fit: cover;">

                                            {{-- ✅ Doctor Info --}}
                                            <div>
                                                <div
                                                    class="{{ $detail->info == 2 ? 'text-muted fs-5' : 'fw-bold fs-4' }}">
                                                    <span class="wrap-indent">
                                                        {{ $detail->dokter->nama_dokter }}
                                                    </span>
                                                </div>

                                                <div class="fst-italic fs-5 text-teal fw-bold"
                                                    style="opacity: 0.7; padding-left: 0.25rem">
                                                    {{ $detail->dokter->keterangan ?? '' }}
                                                </div>
                                            </div>
                                        </div>

                                        {{-- ✅ Time Info --}}
                                        <div class="text-end text-center fw-bold jadwal-time-wrapper flex-shrink-0">
                                            @if ($detail->info == 2)
                                                <span class="tidak text-muted"> - EK</span>
                                            @elseif ($detail->info == 1)
                                                @php
                                                    $start = $detail->mulai
                                                        ? \Carbon\Carbon::parse($detail->mulai)->format('H:i')
                                                        : null;
                                                    $end = $detail->selesai
                                                        ? \Carbon\Carbon::parse($detail->selesai)->format('H:i')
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
                                                        ? \Carbon\Carbon::parse($detail->mulai)->format('H:i')
                                                        : null;
                                                    $end = $detail->selesai
                                                        ? \Carbon\Carbon::parse($detail->selesai)->format('H:i')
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
