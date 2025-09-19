@extends('layouts.app')

@section('title', $title)

@section('content')
    @php
        use Carbon\Carbon;
    @endphp

    <h2>{{ $title }}</h2>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 d-none d-md-block">Edit {{ $title }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="tanggal">Tanggal Praktek</label>
                                <input type="date" name="tanggal" class="form-control mb-4"
                                    value="{{ old('tanggal', \Carbon\Carbon::parse($jadwal->tanggal)->format('Y-m-d')) }}"
                                    required>
                                <input type="hidden" name="template" value="0">
                            </div>

                            <div class="col-md-2">
                                <label for="holiday">Holiday ?</label>
                                <select name="holiday" class="form-control select2" required>
                                    <option value="0" {{ $jadwal->holiday == '0' ? 'selected' : '' }}>Tidak</option>
                                    <option value="1" {{ $jadwal->holiday == '1' ? 'selected' : '' }}>Ya</option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label for="template">Template</label>
                                <select id="template" class="form-control select2">
                                    <option value="">Pilih Template</option>
                                    @foreach ($datatemplate as $tm)
                                        <option value="{{ $tm->id }}">
                                            {{ $tm->nama_template }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div id="form-jadwal-wrapper">
                            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">

                            {{-- Existing detail rows --}}
                            <div id="jadwal-container">
                                @foreach ($jadwal->details as $detail)
                                    <div class="row mb-3 jadwal-item">
                                        <div class="col-md-1 d-flex align-items-end">
                                            <span class="btn btn-light btn-sm handle me-1"><i
                                                    class="fas fa-arrows-alt"></i></span>
                                            <button type="button" class="btn btn-danger btn-sm btn-remove">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <input type="hidden" name="order[]" class="order-input"
                                                value="{{ $loop->index ?? 0 }}">
                                        </div>
                                        <div class="col-md-3">
                                            <select name="dokter_id[]" class="form-control dokter-select" required>
                                                <option value="">Pilih Dokter</option>
                                                @foreach ($datadokter as $dr)
                                                    <option value="{{ $dr->id }}"
                                                        data-poli="{{ $dr->poli->id ?? '' }}"
                                                        {{ $detail->dokter_id == $dr->id ? 'selected' : '' }}>
                                                        {{ $dr->nama_dokter }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <select name="poli_id[]" class="form-control poli-select" required>
                                                <option value="">Pilih Poliklinik</option>
                                                @foreach ($datapoli as $pl)
                                                    <option value="{{ $pl->id }}"
                                                        {{ $detail->poli_id == $pl->id ? 'selected' : '' }}>
                                                        {{ $pl->nama_poli }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <input type="text" name="mulai[]" class="form-control timepicker"
                                                value="{{ \Carbon\Carbon::parse($detail->mulai)->format('H:i') }}"
                                                placeholder="Jam masuk">

                                        </div>
                                        <div class="col-md-2">
                                            <input type="text" name="selesai[]" class="form-control timepicker"
                                                value="{{ $detail->selesai ? \Carbon\Carbon::parse($detail->selesai)->format('H:i') : '' }}"
                                                placeholder="Selesai">

                                        </div>
                                        <div class="col-md-2">
                                            <select name="info[]" class="form-control select2" required>
                                                {{-- <option value="">Pilih Status</option> --}}
                                                <option value="0" {{ $detail->info == '0' ? 'selected' : '' }}>Praktek
                                                </option>
                                                <option value="1" {{ $detail->info == '1' ? 'selected' : '' }}>
                                                    Perjanjian</option>
                                                <option value="2" {{ $detail->info == '2' ? 'selected' : '' }}>Tidak
                                                    Praktek</option>
                                            </select>
                                        </div>

                                    </div>
                                @endforeach
                            </div>

                            <button type="submit" class="btn btn-success mt-3">Update {{ $title }}</button>
                        </div>
                    </form>
                </div>

                <div class="card-footer d-flex justify-content-between align-items-center">
                    <a href="{{ route('jadwal.index') }}" class="btn btn-secondary mt-3">Kembali</a>
                    <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal"
                        data-bs-target="#dokterModal">
                        Tambah Input <i class="fas fa-plus"></i>
                    </button>
                </div>
                <!-- Modal for selecting dokter -->
                <div class="modal fade" id="dokterModal" tabindex="-1" aria-labelledby="dokterModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="dokterModalLabel">Pilih Dokter</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <label for="dokter-multi-select" class="form-label">Dokter (bisa pilih lebih dari
                                    satu)</label>
                                <select id="dokter-multi-select" class="form-control" multiple style="width: 100%">
                                    @foreach ($datapoli as $poli)
                                        <optgroup label="{{ $poli->nama_poli }}">
                                            @foreach ($datadokter->where('poli_id', $poli->id)->where('status', 1) as $dokter)
                                                <option value="{{ $dokter->id }}"
                                                    data-nama="{{ $dokter->nama_dokter }}"
                                                    data-poli="{{ $poli->id }}">
                                                    {{ $dokter->nama_dokter }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary" id="btn-add-dokter-to-form">Tambah ke
                                    Form</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Template for new row --}}
    <template id="jadwal-template">
        <div class="row mb-3 jadwal-item">
            <div class="col-md-1 d-flex align-items-end">
                <span class="btn btn-light btn-sm handle me-1"><i class="fas fa-arrows-alt"></i></span>
                <button type="button" class="btn btn-danger btn-sm btn-remove">
                    <i class="fas fa-trash"></i>
                </button>
                <input type="hidden" name="order[]" class="order-input" value="{{ $loop->index ?? 0 }}">
            </div>
            <div class="col-md-3">
                <select name="dokter_id[]" class="form-control dokter-select" required>
                    <option value="">Pilih Dokter</option>
                    @foreach ($datadokter as $dr)
                        <option value="{{ $dr->id }}" data-poli="{{ $dr->poli->id ?? '' }}">
                            {{ $dr->nama_dokter }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="poli_id[]" class="form-control poli-select" required>
                    <option value="">Pilih Poliklinik</option>
                    @foreach ($datapoli as $pl)
                        <option value="{{ $pl->id }}">{{ $pl->nama_poli }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="text" name="mulai[]" class="form-control timepicker" placeholder="Jam masuk">
            </div>
            <div class="col-md-2">
                <input type="text" name="selesai[]" class="form-control timepicker" placeholder="Selesai">
            </div>
            <div class="col-md-2">
                <select name="info[]" class="form-control select2" required>
                    <option value="">Pilih Status</option>
                    <option value="0">Praktek</option>
                    <option value="1">Perjanjian</option>
                    <option value="2">Tidak Praktek</option>
                </select>
            </div>

        </div>
    </template>
@endsection

@push('styles')
    <style>
        .dragging {
            background-color: #e9f5ff !important;
            opacity: 0.9;
        }
    </style>
@endpush

@push('scripts')
    <!-- SortableJS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        $(document).ready(function() {
            function initFlatpickr($container) {
                $container.find('.timepicker').flatpickr({
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i",
                    time_24hr: true
                });
            }

            // set true for duplicate , false to not be duplicate same dokter
            let preventDuplicate = false;

            function updatedokterOptions() {
                const jadwalItems = $('.jadwal-item');
                const usedPairs = {};

                jadwalItems.each(function() {
                    const poli = $(this).find('[name="poli_id[]"]').val();
                    const dokter = $(this).find('[name="dokter_id[]"]').val();
                    if (poli && dokter) {
                        if (!usedPairs[poli]) usedPairs[poli] = [];
                        if (!usedPairs[poli].includes(dokter)) {
                            usedPairs[poli].push(dokter);
                        }
                    }
                });

                jadwalItems.each(function() {
                    const currentRow = $(this);
                    const currentdokter = currentRow.find('[name="dokter_id[]"]').val();
                    const currentPoli = currentRow.find('[name="poli_id[]"]').val();

                    currentRow.find('[name="dokter_id[]"] option').each(function() {
                        const value = $(this).val();
                        $(this).prop('disabled', false);
                        if (
                            preventDuplicate && // ✅ only block if flag is true
                            value &&
                            currentPoli &&
                            usedPairs[currentPoli] &&
                            usedPairs[currentPoli].includes(value) &&
                            value !== currentdokter
                        ) {
                            $(this).prop('disabled', true);
                        }
                    });

                    currentRow.find('[name="dokter_id[]"]').select2();
                });
            }

            // Initialize Sortable
            const sortable = new Sortable(document.getElementById('jadwal-container'), {
                handle: '.handle',
                animation: 150,
                ghostClass: 'dragging', // <- Add this
                onEnd: function() {
                    updateOrderInputs();
                }
            });

            function updateOrderInputs() {
                $('#jadwal-container .jadwal-item').each(function(index) {
                    $(this).find('.order-input').val(index);
                });
            }

            // Initialize existing fields on load
            $('#jadwal-container .poli-select, #jadwal-container .dokter-select').select2({
                dropdownParent: $('#form-jadwal-wrapper')
            });
            initFlatpickr($('#jadwal-container'));
            updatedokterOptions();

            // Add new row
            $('#btn-add-form').on('click', function() {
                const lastRow = $('#jadwal-container .jadwal-item').last();
                if (lastRow.length && lastRow.find('select').filter(function() {
                        return !this.value;
                    }).length > 0) {
                    alert('Silakan lengkapi data sebelumnya terlebih dahulu.');
                    return;
                }

                const template = document.getElementById('jadwal-template');
                const clone = template.content.cloneNode(true);
                const $clone = $(clone);
                $('#jadwal-container').append($clone);

                const $newItem = $('#jadwal-container .jadwal-item').last();
                $newItem.find('.poli-select, .dokter-select').select2({
                    dropdownParent: $('#form-jadwal-wrapper')
                });
                initFlatpickr($newItem);
                updatedokterOptions();
                updateOrderInputs();
            });

            $(document).on('click', '.btn-remove', function() {
                $(this).closest('.jadwal-item').remove();
                updateOrderInputs();
            });

            $(document).on('change', '[name="poli_id[]"], [name="dokter_id[]"]', function() {
                updatedokterOptions();
            });

            $(document).on('change', '.dokter-select', function() {
                const poliId = $(this).find(':selected').data('poli');
                const row = $(this).closest('.jadwal-item');
                if (poliId) {
                    row.find('.poli-select').val(poliId).trigger('change');
                }
            });

            // Init Select2 in modal
            $('#dokter-multi-select').select2({
                dropdownParent: $('#dokterModal'),
                width: '100%',
                placeholder: "Pilih dokter berdasarkan poli"
            });

            // Add selected dokter to the form
            $('#btn-add-dokter-to-form').on('click', function() {
                const selectedDokter = $('#dokter-multi-select').select2('data');

                if (selectedDokter.length === 0) {
                    showToast('Silakan pilih minimal satu dokter.', 'danger');
                    return;
                }

                $('#form-jadwal-wrapper').show();

                selectedDokter.forEach(dokter => {
                    const template = document.getElementById('jadwal-template');
                    const clone = template.content.cloneNode(true);
                    const $clone = $(clone);

                    const poliId = dokter.element.dataset.poli;

                    $clone.find('[name="dokter_id[]"]').val(dokter.id);
                    $clone.find('[name="dokter_id[]"] option').each(function() {
                        if ($(this).val() == dokter.id) {
                            $(this).prop('selected', true);
                        }
                    });

                    if (poliId) {
                        $clone.find('[name="poli_id[]"]').val(poliId);
                    }

                    $('#jadwal-container').append($clone);

                    const $newItem = $('#jadwal-container .jadwal-item').last();
                    $newItem.find('.poli-select, .dokter-select').select2({
                        dropdownParent: $('#form-jadwal-wrapper')
                    });

                    initFlatpickr($newItem);
                });

                updatedokterOptions();
                updateOrderInputs();

                // Reset and close modal
                $('#dokter-multi-select').val(null).trigger('change');
                $('#dokterModal').modal('hide');
            });

            function updateModalOptions() {
                const selectedDokterIds = $('[name="dokter_id[]"]').map(function() {
                    return $(this).val();
                }).get();

                $('#dokter-multi-select option').each(function() {
                    const value = $(this).val();
                    if (preventDuplicate) {
                        $(this).prop('disabled', selectedDokterIds.includes(value));
                    } else {
                        $(this).prop('disabled', false); // allow duplicates
                    }
                });

                $('#dokter-multi-select').trigger('change.select2');
            }

            // Call this whenever modal opens
            $('#dokterModal').on('shown.bs.modal', function() {
                updateModalOptions();
            });
        });
    </script>
@endpush
