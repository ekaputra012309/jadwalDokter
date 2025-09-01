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
                                        <th>Jadwal Praktek</th>
                                        <th>Holiday</th>
                                        <th>Di buat oleh</th>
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
        function openPreviewWindow(id) {
            const basePreviewUrl = "{{ url('preview') }}";

            const url = `${basePreviewUrl}/${id}`;
            const width = 780;
            const height = 800;
            const left = (screen.width / 2) - (width / 2);
            const top = (screen.height / 2) - (height / 2);

            window.open(
                url,
                'JadwalPreview',
                `width=${width},height=${height},top=${top},left=${left},resizable=no,scrollbars=yes`
            );
        }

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
                ajax: "{{ route('jadwals.data') }}",
                columns: [{
                        data: 'checkbox',
                        name: 'checkbox',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'tanggal',
                        name: 'tanggal'
                    },
                    {
                        data: 'holiday',
                        name: 'holiday'
                    },
                    {
                        data: 'user.name',
                        name: 'user.name'
                    },
                    {
                        data: 'id',
                        name: 'id',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return `
                            <button onclick="openPreviewWindow(${data})" class="btn btn-sm btn-success">
                                <i class="fas fa-search"></i> Preview
                            </button>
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
                window.location.href = "{{ route('jadwal.create') }}";
            });

            // Edit
            $('#edit-btn').on('click', function() {
                let selected = $('.row-checkbox:checked');
                if (selected.length !== 1) {
                    showToast('Please select exactly one item to edit.', 'danger');
                    return;
                }
                let id = selected.val();
                window.location.href = "{{ url('jadwal') }}/" + id + "/edit";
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

                confirmModal('Are you sure you want to delete selected jadwal?', function() {
                    $.ajax({
                        url: "{{ route('deleteJadwal') }}",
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
        });
    </script>
@endsection
