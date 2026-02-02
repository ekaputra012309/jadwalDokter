<div class="{{ $singleColumn ? 'd-flex flex-column min-vh-100' : 'd-flex flex-column min-vh-100' }}">
    <div class="d-flex flex-column justify-content-center align-items-center"
        style="margin-top: {{ $singleColumn ? '150px' : '' }}">
        <div class="text-center mb-0">
            <img src="{{ asset($clinicPrefix ? 'img/logors3.png' : 'img/logors3.png') }}" alt="logo rs">
        </div>

        <h1 class="fw-bold {{ $singleColumn ? 'my-3' : '' }}">
            @if ($clinicPrefix)
                <span class="siaga">{{ $clinicPrefix }}</span>
                <span class="siaga2">Clinic</span>
                {{-- @else --}}
                {{-- <span class="siaga3">Jadwal Praktek Dokter</span> --}}
            @endif
        </h1>

        <div class="card text-bg-primary text-white {{ $singleColumn ? 'my-3' : 'mb-1' }}" style="width: 640px">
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
                <div class="row row-cols-1 mt-3">
                    @foreach ($grouped as $poliId => $details)
                        @php
                            $firstDetail = $details->first();
                            $poliName = $firstDetail?->dokter?->poli?->nama_poli ?? 'Poli Tidak Diketahui';
                        @endphp

                        <div class="col d-flex justify-content-center my-4">
                            <div class="card h-100 overflow-hidden "
                                style="border-radius: 1rem; width: 83%; max-width: 700px;">
                                <div class="card-header p-0 text-center fw-bold text-bg-primary fs-5">
                                    {{ $poliName }}
                                </div>
                                <div class="card-body px-3 fs-5 ">
                                    @foreach ($details as $detail)
                                        <div class="d-flex justify-content-between align-items-top">
                                            <div class="d-flex align-items-center">
                                                {{-- ✅ Doctor Photo --}}
                                                {{-- <img src="{{ $detail->dokter->foto && Storage::disk('public')->exists($detail->dokter->foto)
                                                ? asset('storage/' . $detail->dokter->foto)
                                                : asset('storage/foto/dokter.png') }}"
                                                alt="Foto Dokter" width="50" height="50"
                                                class="rounded-circle me-3" style="object-fit: cover;"> --}}

                                                {{-- ✅ Doctor Info — make this vertically centered --}}
                                                <div class="d-flex flex-column justify-content-center">
                                                    <div
                                                        class="{{ $detail->info == 2 ? 'text-muted fs-6' : 'fw-bold fs-5' }}">
                                                        {{-- <span class="wrap-indent"> --}}
                                                        <span>
                                                            {{ $detail->dokter->nama_dokter }}
                                                        </span>
                                                    </div>

                                                    <div class="fst-italic fs-6 text-teal fw-bold"
                                                        style="opacity: 0.7; padding-left: 1.5rem">
                                                        {{ $detail->dokter->keterangan ?? '' }}
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- ✅ Time Info --}}
                                            <div class="text-end text-center fw-bold jadwal-time-wrapper flex-shrink-0"
                                                style="padding-top: 2px">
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

                    <div class="col d-flex justify-content-center my-4">
                        <div class="card h-100 overflow-hidden"
                            style="border-radius: 1rem; width: 83%; max-width: 700px;">
                            <div class="card-header p-0 text-center fw-bold text-bg-primary fs-5">
                                TETAP BUKA
                            </div>
                            <div class="card-body px-3 fs-5 ">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="w-100"> <!-- Ensures full width -->
                                        <table class="table table-borderless m-0 w-100 fw-bold align-middle p-0">
                                            <tbody>
                                                @foreach ($fasilitas as $item)
                                                    <tr>
                                                        <td class="p-0">
                                                            <span class="d-inline-flex align-items-center">
                                                                <i class="fas fa-circle"
                                                                    style="font-size: 0.5rem; margin-right: 0.5rem;"></i>
                                                                {{ $item->nama_fasilitas }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            {{-- <tr>
                                                <td class="p-0">
                                                    <span class="d-inline-flex align-items-center">
                                                        <i class="fas fa-circle"
                                                            style="font-size: 0.5rem; margin-right: 0.5rem;"></i>
                                                        Radiologi
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="p-0">
                                                    <span class="d-inline-flex align-items-center">
                                                        <i class="fas fa-circle"
                                                            style="font-size: 0.5rem; margin-right: 0.5rem;"></i>
                                                        Farmasi
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="p-0">
                                                    <span class="d-inline-flex align-items-center">
                                                        <i class="fas fa-circle"
                                                            style="font-size: 0.5rem; margin-right: 0.5rem;"></i>
                                                        MRI
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="p-0">
                                                    <span class="d-inline-flex align-items-center">
                                                        <i class="fas fa-circle"
                                                            style="font-size: 0.5rem; margin-right: 0.5rem;"></i>
                                                        BMD
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="p-0">
                                                    <span class="d-inline-flex align-items-center">
                                                        <i class="fas fa-circle"
                                                            style="font-size: 0.5rem; margin-right: 0.5rem;"></i>
                                                        Laboratorium
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="p-0">
                                                    <span class="d-inline-flex align-items-center">
                                                        <i class="fas fa-circle"
                                                            style="font-size: 0.5rem; margin-right: 0.5rem;"></i>
                                                        Ambulance
                                                    </span>
                                                </td>
                                            </tr> --}}
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            @else
                {{-- Two-column masonry layout on normal days --}}
                <div class="row">
                    <div class="col-md-6">
                        @php renderPoli($leftPoli, $grouped); @endphp
                    </div>
                    <div class="col-md-6">
                        @php renderPoli($rightPoli, $grouped); @endphp

                        <div class="d-flex justify-content-center mt-2 text-primary">Jadwal sewaktu-waktu dapat berubah
                        </div>
                        {{-- 📞 Contact Us Card (Positioned Right) --}}
                        {{-- <div class="d-flex justify-content-end">
                        <div class="card shadow mt-2"
                            style="border-radius: 1rem; width: fit-content; min-width: 150px;">
                            <div class="text-center text-bg-primary fw-bold py-1 px-3"
                                style="border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
                                Hubungi Kami
                            </div>

                            <div class="bg-white py-1 px-1" style="border-radius: 1rem;">
                                <div class="d-flex align-items-center mb-2 px-2 py-1 rounded"
                                    style="background-color: #25D366; min-width: 180px;">
                                    <i class="fab fa-whatsapp fa-2x text-white me-2"></i>
                                    <div class="text-white">
                                        <div class="fw-bold" style="line-height: 1;">
                                            PENDAFTARAN
                                        </div>
                                        <div class="fw-bold" style="line-height: 1;">
                                            0811-8996-586
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center px-2 py-1 rounded"
                                    style="background-color: #25D366; min-width: 180px;">
                                    <i class="fab fa-whatsapp fa-2x text-white me-2"></i>
                                    <div class="text-white">
                                        <div class="fw-bold" style="line-height: 1;">
                                            CUSTOMER CARE
                                        </div>
                                        <div class="fw-bold" style="line-height: 1;">
                                            0811-8996-581
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> --}}

                    </div>
                </div>
            @endif
        @endif
    </div>

    <div
        class="d-flex flex-column justify-content-center align-items-center {{ $singleColumn ? 'mt-auto' : 'mt-auto' }}">
        {{-- <div class="d-flex flex-column justify-content-center align-items-center"> --}}
        <div class="text-center {{ $singleColumn ? 'mt-4' : 'mt-2' }}" style="font-size: 1rem">
            <h6 class="text-primary">
                @if ($singleColumn)
                    <span class="fs-6 fw-bold">Jadwal sewaktu-waktu dapat berubah</span> <br>
                @endif
                <span class="fs-6 fw-bold">Hubungi kami</span>
                <span class="m-1"></span>
                <span class="btn text-primary fw-bold {{ $singleColumn ? 'mt-1 px-3' : 'p-1' }}"
                    style="background-color: #25D366; font-size: {{ $singleColumn ? '1.12rem' : '11pt' }}">
                    PENDAFTARAN <span style="{{ $singleColumn ? '' : 'font-size: 1.25rem' }}">
                        <i class="fab fa-whatsapp"></i> 0811-8996-586</span>
                </span>
                {{-- @else --}}
                {{-- <span>Jadwal sewaktu-waktu dapat berubah</span> --}}
                {{-- <span class="btn text-white fw-bold" style="background-color: #25D366;">
                    PENDAFTARAN <i class="fab fa-whatsapp"></i> 0811-8996-586
                </span> --}}
                {{-- @endif --}}
            </h6>
        </div>

        <div class="card shadow text-bg-primary px-3" style="max-width: 100%; border-radius: 1rem;">
            <div class="card-body d-flex flex-column flex-md-row align-items-center justify-content-center gap-3"
                style="font-size: {{ $singleColumn ? '1.03rem' : '1.2rem' }}; padding: 0.5rem 2rem">
                <span class="d-flex align-items-center gap-2">
                    <i class="fas fa-phone-alt"></i> (021) 7972750
                </span>
                <span class="d-flex align-items-center gap-2">
                    <i class="fab fa-instagram"></i> @rssiagaraya
                </span>
                <span class="d-flex align-items-center gap-2">
                    <i class="fab fa-edge"></i> www.rsorthopedisiagaraya.id
                </span>
            </div>
        </div>
    </div>
</div>
