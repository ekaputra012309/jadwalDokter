@extends('layouts.app')

@section('title', $title)

@section('content')
    <h2>{{ $title }}</h2>
    <!-- New Row for DataTable -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 d-none d-md-block">Data {{ $title }}</h5>
                    <div>
                        <button id="add-btn" class="btn btn-sm btn-success" title="Add">Add <i
                                class="fas fa-plus"></i></button>
                        <button id="edit-btn" class="btn btn-sm btn-primary ms-2" title="Edit">Edit <i
                                class="fas fa-edit"></i></button>
                        <button id="delete-btn" class="btn btn-sm btn-danger ms-2" title="Delete">Hapus <i
                                class="fas fa-trash-alt"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div id="table-wrapper">
                        <div class="table-responsive">
                            <table id="example" class="table table-striped" style="width:100%">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="select-all"></th>
                                        <th>Foto</th>
                                        <th>Nama Dokter</th>
                                        <th>Spesialis</th>
                                        <th>Keterangan</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
                ajax: "{{ route('dokters.data') }}",
                columns: [{
                        data: 'checkbox',
                        name: 'checkbox',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'foto',
                        name: 'foto',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'nama_dokter',
                        name: 'nama_dokter'
                    },
                    {
                        data: 'poli.nama_poli',
                        name: 'poli.nama_poli'
                    },
                    {
                        data: 'keterangan',
                        name: 'keterangan'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        render: function(data, type, row) {
                            return row.status_raw == '1' ?
                                '<span class="badge bg-success">Aktif</span>' :
                                '<span class="badge bg-danger">Nonaktif</span>';
                        }
                    },
                    {
                        data: 'id',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            let statusButton = row.status_raw == '1' ?
                                `<button class="btn btn-sm btn-danger toggle-status" data-id="${data}" data-status="0">Nonaktifkan</button>` :
                                `<button class="btn btn-sm btn-success toggle-status" data-id="${data}" data-status="1">Aktifkan</button>`;

                            return `                                
                                ${statusButton}
                            `;
                        }
                    }

                ]
            });

            // Keep your checkbox logic here
            $(document).on('click', '#select-all', function() {
                $('.row-checkbox').prop('checked', this.checked);
            });

            $(document).on('change', '.row-checkbox', function() {
                if (!this.checked) {
                    $('#select-all').prop('checked', false);
                }
            });

            // Add
            $('#add-btn').on('click', function() {
                window.location.href = "{{ route('dokter.create') }}";
            });

            // Edit
            $('#edit-btn').on('click', function() {
                let selected = $('.row-checkbox:checked');
                if (selected.length !== 1) {
                    showToast('Please select exactly one item to edit.', 'danger');
                    return;
                }
                let id = selected.val();
                window.location.href = "{{ url('dokter') }}/" + id + "/edit";
            });

            // Delete
            $('#delete-btn').on('click', function() {
                let selected = $('.row-checkbox:checked');
                if (selected.length === 0) {
                    showToast('Please select at least one item to delete.', 'danger');
                    return;
                }

                let ids = selected.map(function() {
                    return $(this).val();
                }).get();

                confirmModal('Are you sure you want to delete selected dokter?', function() {
                    $.ajax({
                        url: "{{ route('deleteDokter') }}",
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            ids: ids
                        },
                        success: function(res) {
                            table.ajax.reload(null,
                                false); // false = keep current pagination
                            showToast('Dokter deleted successfully!', 'success');
                        },
                        error: function() {
                            alert('Failed to delete. Please try again.');
                        }
                    });
                });
            });
        });
    </script>

    <script>
        $(document).on('click', '.toggle-status', function() {
            const id = $(this).data('id');
            const newStatus = $(this).data('status');

            confirmModal('Yakin ingin mengubah status dokter ini?', function() {
                $.ajax({
                    url: "{{ url('dokters') }}/" + id + "/toggle-status",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        status: newStatus
                    },
                    success: function(res) {
                        $('#example').DataTable().ajax.reload(null,
                            false); // reload without resetting page
                        showToast('Status berhasil diperbarui!', 'success');
                    },
                    error: function() {
                        showToast('Gagal memperbarui status.', 'danger');
                    }
                });
            });
        });
    </script>

@endsection
