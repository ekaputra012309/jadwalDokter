@extends('layouts.app')

@section('title', $title)

@section('content')
    <h2>{{ $title }}</h2>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 d-none d-md-block">Input {{ $title }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('jadwal.store') }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="tanggal">Tanggal Praktek</label>
                                <input type="date" name="tanggal" id="tanggal" class="form-control mb-4"
                                    value="{{ $datenow }}" required>
                                <input type="hidden" name="template" value="0">
                            </div>

                            <div class="col-md-2">
                                <label for="holiday">Holiday ?</label>
                                <select id="holiday" class="form-control select2" disabled>
                                    <option value="0">Tidak</option>
                                    <option value="1">Ya</option>
                                </select>
                                <input type="hidden" name="holiday" id="holiday_value" value="0">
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
                        <!-- Hidden form initially -->
                        <div id="form-jadwal-wrapper" style="display: none;">
                            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                            <div id="jadwal-container"></div>
                            <button type="submit" class="btn btn-success mt-3">Simpan</button>
                        </div>
                    </form>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <a href="{{ route('jadwal.index') }}" class="btn btn-secondary mt-3">Kembali</a>
                    <div>
                        <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal"
                            data-bs-target="#dokterModal">
                            Tambah Input <i class="fas fa-plus"></i>
                        </button>
                    </div>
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
                                <label for="dokter-multi-select" class="form-label">Dokter (Bisa pilih lebih dari
                                    satu)</label>
                                <select id="dokter-multi-select" class="form-control" multiple style="width: 100%">
                                    @foreach ($datapoli as $poli)
                                        <optgroup label="{{ $poli->nama_poli }}">
                                            @foreach ($datadokter->where('poli_id', $poli->id)->where('status', 1) as $dokter)
                                                <option value="{{ $dokter->id }}" data-nama="{{ $dokter->nama_dokter }}"
                                                    data-poli="{{ $poli->id }}">
                                                    {{ $dokter->nama_dokter }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary" id="btn-add-dokter">Tambah ke Form</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Jadwal Row Template -->
    <template id="jadwal-template">
        <div class="row mb-3 jadwal-item">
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
                <select name="info[]" class="form-control " required>
                    {{-- <option value="">Pilih Status</option> --}}
                    <option value="0">Praktek</option>
                    <option value="1">Perjanjian</option>
                    <option value="2">Tidak Praktek</option>
                </select>
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-danger btn-sm btn-remove">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    </template>
@endsection

@push('scripts')
    <script>
        let selectedOrder = [];

        $(document).ready(function() {

            function initFlatpickr($container) {
                $container.find('.timepicker').flatpickr({
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i",
                    time_24hr: true
                });
            }

            function updateHariOptions() {
                const jadwalItems = $('.jadwal-item');
                const usedPairs = {};

                // Step 1: Collect selected pairs
                jadwalItems.each(function() {
                    const poli = $(this).find('[name="poli_id[]"]').val();
                    const hari = $(this).find('[name="dokter_id[]"]').val();

                    if (poli && hari) {
                        if (!usedPairs[poli]) usedPairs[poli] = [];
                        if (!usedPairs[poli].includes(hari)) {
                            usedPairs[poli].push(hari);
                        }
                    }
                });

                // Step 2: Disable already selected `hari` for the same `poli`
                jadwalItems.each(function() {
                    const currentRow = $(this);
                    const currentHari = currentRow.find('[name="dokter_id[]"]').val();
                    const currentPoli = currentRow.find('[name="poli_id[]"]').val();

                    currentRow.find('[name="dokter_id[]"] option').each(function() {
                        const value = $(this).val();

                        // Always enable by default
                        $(this).prop('disabled', false);

                        if (
                            value &&
                            currentPoli &&
                            usedPairs[currentPoli] &&
                            usedPairs[currentPoli].includes(value) &&
                            value !== currentHari
                        ) {
                            $(this).prop('disabled', true);
                        }
                    });

                    // Refresh Select2
                    currentRow.find('[name="dokter_id[]"]').select2();
                });
            }

            $('#btn-add-form').on('click', function() {
                $('#form-jadwal-wrapper').show();

                // Prevent adding new row if last one is incomplete
                const lastRow = $('#jadwal-container .jadwal-item').last();
                if (lastRow.length && lastRow.find('select').filter(function() {
                        return !this.value;
                    }).length > 0) {
                    showToast('Silakan lengkapi data sebelumnya terlebih dahulu.', 'danger');
                    return;
                }

                // Clone template
                const template = document.getElementById('jadwal-template');
                const clone = template.content.cloneNode(true);
                const $clone = $(clone); // Wrap in jQuery for chaining

                // Append to DOM
                $('#jadwal-container').append($clone);

                // Re-select the item just appended
                const $newItem = $('#jadwal-container .jadwal-item').last();

                // Initialize Select2
                $newItem.find('.poli-select').select2({
                    dropdownParent: $('#form-jadwal-wrapper')
                });

                $newItem.find('.dokter-select').select2({
                    dropdownParent: $('#form-jadwal-wrapper')
                });

                // Initialize Flatpickr
                initFlatpickr($newItem);
                updateHariOptions();
            });

            // Remove a row
            $(document).on('click', '.btn-remove', function() {
                $(this).closest('.jadwal-item').remove();
            });

            $(document).on('change', '[name="poli_id[]"], [name="dokter_id[]"]', function() {
                updateHariOptions();
            });

            $(document).on('change', '.dokter-select', function() {
                const poliId = $(this).find(':selected').data('poli');
                const row = $(this).closest('.jadwal-item');
                if (poliId) {
                    row.find('.poli-select').val(poliId).trigger('change');
                }
            });

            // Init Select2 inside modal
            $('#dokter-multi-select').select2({
                dropdownParent: $('#dokterModal'),
                width: '100%',
                placeholder: "Pilih dokter berdasarkan poli"
            }).on('select2:select', function(e) {
                const id = e.params.data.id;
                if (!selectedOrder.includes(id)) {
                    selectedOrder.push(id);
                }
            }).on('select2:unselect', function(e) {
                const id = e.params.data.id;
                selectedOrder = selectedOrder.filter(d => d !== id);
            });

            // Add selected dokter(s) to the form
            $('#btn-add-dokter').on('click', function() {
                const selectedData = $('#dokter-multi-select').select2('data');
                const selectedDokter = selectedOrder.map(id => selectedData.find(d => d.id == id)).filter(
                    Boolean);

                if (selectedDokter.length === 0) {
                    showToast('Silakan pilih minimal satu dokter.', 'danger');
                    return;
                }

                $('#form-jadwal-wrapper').show();

                selectedDokter.forEach(dokter => {
                    // Clone template
                    const template = document.getElementById('jadwal-template');
                    const clone = template.content.cloneNode(true);
                    const $clone = $(clone);

                    // Set selected dokter
                    $clone.find('[name="dokter_id[]"]').val(dokter.id);
                    $clone.find('[name="dokter_id[]"] option').each(function() {
                        if ($(this).val() == dokter.id) $(this).prop('selected', true);
                    });

                    // Set poli based on data-poli
                    const poliId = dokter.element.dataset.poli;
                    if (poliId) {
                        $clone.find('[name="poli_id[]"]').val(poliId);
                    }

                    $('#jadwal-container').append($clone);

                    const $newItem = $('#jadwal-container .jadwal-item').last();

                    $newItem.find('.poli-select').select2({
                        dropdownParent: $('#form-jadwal-wrapper')
                    });
                    $newItem.find('.dokter-select').select2({
                        dropdownParent: $('#form-jadwal-wrapper')
                    });

                    initFlatpickr($newItem);
                });

                updateHariOptions();

                // Clear and close modal
                $('#dokter-multi-select').val(null).trigger('change');
                $('#dokterModal').modal('hide');
                selectedOrder = [];
            });

            $('#template').on('change', function() {
                let templateId = $(this).val();
                if (!templateId) return;

                const templateLoadUrl = "{{ route('template.load', ['id' => ':id']) }}";
                let url = templateLoadUrl.replace(':id', templateId);

                $.get(url, function(data) {
                    $('#form-jadwal-wrapper').show();
                    $('#jadwal-container').empty(); // Clear existing rows

                    data.details.forEach(function(detail) {
                        const template = document.getElementById('jadwal-template');
                        const clone = template.content.cloneNode(true);
                        const $clone = $(clone);

                        // Set values in clone
                        $clone.find('select[name="dokter_id[]"]').val(detail.dokter_id);
                        $clone.find('select[name="poli_id[]"]').val(detail.poli_id);
                        $clone.find('input[name="mulai[]"]').val(detail.mulai);
                        $clone.find('input[name="selesai[]"]').val(detail.selesai);
                        $clone.find('select[name="info[]"]').val(detail.info);

                        // Append to container
                        $('#jadwal-container').append($clone);

                        const $newItem = $('#jadwal-container .jadwal-item').last();
                        $newItem.find('.poli-select').select2({
                            dropdownParent: $('#form-jadwal-wrapper')
                        });
                        $newItem.find('.dokter-select').select2({
                            dropdownParent: $('#form-jadwal-wrapper')
                        });

                        $newItem.find('.timepicker').flatpickr({
                            enableTime: true,
                            noCalendar: true,
                            dateFormat: "H:i",
                            time_24hr: true
                        });
                    });

                    updateHariOptions();
                });
            });

            // check tanggal to match $dateholidays
            function checkHoliday() {
                let selectedDate = $('#tanggal').val();
                let holidays = @json($dateholidays);

                let holiday = holidays.find(function(item) {
                    return item.date_holiday === selectedDate;
                });

                if (holiday) {
                    // Holiday = 1
                    $('#holiday').val('1').trigger('change');
                    $('#holiday_value').val('1');

                    // Template 13 can be selected
                    $('#template option[value="13"]').prop('disabled', false);

                } else {
                    // Holiday = 0
                    $('#holiday').val('0').trigger('change');
                    $('#holiday_value').val('0');

                    // Template 13 cannot be selected
                    $('#template option[value="13"]').prop('disabled', true);

                    // If template 13 was already selected, reset it
                    if ($('#template').val() === '13') {
                        $('#template').val('').trigger('change');
                    }
                }

                // Refresh Select2
                $('#template').trigger('change.select2');
            }

            $(document).ready(function() {

                // Check when page first loads
                checkHoliday();

                // Check whenever tanggal changes
                $('#tanggal').on('change', function() {
                    checkHoliday();
                });

            });
        });
    </script>
@endpush
