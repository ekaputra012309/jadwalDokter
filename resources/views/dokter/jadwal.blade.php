@extends('layouts.app')

@section('title', $title)

@section('content')
    <h2>{{ $title }}</h2>

    <!-- Dokter Info -->
    <div class="row mb-3">
        <div class="col-md-12">
            <label for="nama_dokter" class="form-label">Nama Dokter</label>
            <input type="text" class="form-control" value="{{ $dokter->nama_dokter }}" readonly>
        </div>
    </div>

    <!-- Button to show the form -->
    <div class="mb-3">
        <button type="button" class="btn btn-primary mb-3" id="btn-add-form">
            Tambah Input <i class="fas fa-plus"></i>
        </button>
    </div>

    <!-- Hidden form initially -->
    <div id="form-jadwal-wrapper" style="display: none;">
        <form action="{{ route('dokters.sjadwal') }}" method="POST">
            @csrf
            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
            <input type="hidden" name="dokter_id" value="{{ $dokter->id }}">

            <div id="jadwal-container"></div>

            <button type="submit" class="btn btn-success mt-3">Simpan</button>
        </form>
    </div>

    <!-- Jadwal Row Template -->
    <template id="jadwal-template">
        <div class="row mb-3 jadwal-item">
            <div class="col-md-3">
                <select name="poli_id[]" class="form-control poli-select" required>
                    <option value="">Pilih Poliklinik</option>
                    @foreach ($datapoli as $pl)
                        <option value="{{ $pl->id }}">{{ $pl->nama_poli }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="hari_id[]" class="form-control hari-select" required>
                    <option value="">Pilih Hari</option>
                    @foreach ($datahari as $hr)
                        <option value="{{ $hr->id }}">{{ $hr->nama_hari }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="text" name="mulai[]" class="form-control timepicker" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="selesai[]" class="form-control timepicker">
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-danger btn-sm btn-remove">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    </template>

    <br>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 d-none d-md-block">Data {{ $title }}</h5>
            <button id="delete-btn" class="btn btn-sm btn-danger ms-2" title="Delete">Hapus <i
                    class="fas fa-trash-alt"></i></button>
        </div>
        <div class="card-body">
            <div id="table-wrapper">
                <div class="table-responsive">
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="select-all"></th>
                                <th>Poliklinik</th>
                                <th>Hari</th>
                                <th>Jam</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('dokter.index') }}" class="btn btn-secondary mt-3">Kembali</a>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let table = $('#example').DataTable({
                columnDefs: [{
                    targets: 0,
                    width: '50px'
                }, ],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search..."
                },
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('jadwals.data') }}",
                    data: {
                        dokter_id: {{ $dokter->id }}
                    }
                },
                columns: [{
                        data: 'checkbox',
                        name: 'checkbox',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'poli.nama_poli',
                        name: 'poli.nama_poli'
                    },
                    {
                        data: 'hari.nama_hari',
                        name: 'hari.nama_hari'
                    },
                    {
                        data: 'jam',
                        name: 'jam'
                    },
                ]
            });

            $('#delete-btn').on('click', function() {
                let selected = $('.row-checkbox:checked');
                if (selected.length === 0) {
                    showToast('Please select at least one item to delete.', 'danger');
                    return;
                }

                let ids = selected.map(function() {
                    return $(this).val();
                }).get();

                confirmModal('Are you sure you want to delete selected jadwal?', function() {
                    $.ajax({
                        url: "{{ route('jadwal.delete-multiple') }}",
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            ids: ids
                        },
                        success: function(res) {
                            table.ajax.reload(null,
                                false); // false = keep current pagination
                            showToast('Jadwal deleted successfully!', 'success');
                        },
                        error: function() {
                            alert('Failed to delete. Please try again.');
                        }
                    });
                });
            });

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
                    const hari = $(this).find('[name="hari_id[]"]').val();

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
                    const currentHari = currentRow.find('[name="hari_id[]"]').val();
                    const currentPoli = currentRow.find('[name="poli_id[]"]').val();

                    currentRow.find('[name="hari_id[]"] option').each(function() {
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
                    currentRow.find('[name="hari_id[]"]').select2();
                });
            }

            $('#btn-add-form').on('click', function() {
                $('#form-jadwal-wrapper').show();

                // Prevent adding new row if last one is incomplete
                const lastRow = $('#jadwal-container .jadwal-item').last();
                if (lastRow.length && lastRow.find('select, input').filter(function() {
                        return !this.value;
                    }).length > 0) {
                    alert('Silakan lengkapi data sebelumnya terlebih dahulu.');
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

                $newItem.find('.hari-select').select2({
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

            $(document).on('change', '[name="poli_id[]"], [name="hari_id[]"]', function() {
                updateHariOptions();
            });

        });
    </script>
@endpush
