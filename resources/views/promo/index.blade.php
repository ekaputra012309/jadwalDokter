@extends('layouts.app')

@section('title', $title)

@section('content')
    <h2>{{ $title }}</h2>
    <!-- New Row for DataTable -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 d-none d-md-block">Slider {{ $title }}</h5>
                    <div>
                        <button id="add-btn" class="btn btn-sm btn-success" title="Add">Add <i
                                class="fas fa-plus"></i></button>
                        {{-- <button id="edit-btn" class="btn btn-sm btn-primary ms-2" title="Edit">Edit <i
                                class="fas fa-edit"></i></button> --}}
                        {{-- <button id="delete-btn" class="btn btn-sm btn-danger ms-2" title="Delete">Hapus <i
                                class="fas fa-trash-alt"></i></button> --}}
                    </div>
                </div>
                <div class="card-body">
                    <div class="row" id="promo-grid" data-masonry='{"percentPosition": true }'>
                        @forelse($promos as $promo)
                            <div class="col-sm-3 col-lg-3 mb-4">
                                <div class="card">
                                    {{-- 🎥 Check if the file is a video or an image --}}
                                    @php
                                        $extension = pathinfo($promo->gambar, PATHINFO_EXTENSION);
                                    @endphp

                                    @if (in_array(strtolower($extension), ['mp4', 'mov', 'avi']))
                                        {{-- Render Video Player --}}
                                        <video class="card-img-top" controls style="max-height: 250px; object-fit: cover;">
                                            <source src="{{ asset('storage/' . $promo->gambar) }}"
                                                type="video/{{ $extension == 'mov' ? 'quicktime' : $extension }}">
                                            Your browser does not support the video tag.
                                        </video>
                                    @else
                                        {{-- Render Image --}}
                                        <img src="{{ asset('storage/' . $promo->gambar) }}" class="card-img-top"
                                            alt="Promo Image" style="height: 30%; object-fit: cover;">
                                    @endif

                                    <div class="card-body">
                                        <h5 class="card-title d-flex justify-content-between align-items-center">
                                            <span>Periode Promo</span>
                                            <span>
                                                <button class="btn btn-sm btn-outline-primary edit-btn"
                                                    data-id="{{ $promo->id }}" title="Edit">
                                                    <i class="fas fa-pen"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger delete-btn"
                                                    data-id="{{ $promo->id }}" title="Delete">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </span>
                                        </h5>
                                        <p class="card-text">
                                            <strong>{{ $promo->periode }}</strong>
                                            @if (!empty($promo->keterangan))
                                                <br>*{{ $promo->keterangan }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted">Tidak ada promo tersedia.</p>
                        @endforelse
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Add
            $('#add-btn').on('click', function() {
                window.location.href = "{{ route('promo.create') }}";
            });

            $('.edit-btn').on('click', function() {
                let id = $(this).data('id');
                window.location.href = "{{ url('promo') }}/" + id + "/edit";
            });

            // Delete
            $('.delete-btn').on('click', function() {
                let id = $(this).data('id');

                confirmModal('Are you sure you want to delete this promo?', function() {
                    $.ajax({
                        url: "{{ url('promo') }}/" + id, // ✅ use the ID in the URL
                        type: 'POST', // still POST
                        data: {
                            _token: '{{ csrf_token() }}',
                            _method: 'DELETE' // ✅ override to DELETE
                        },
                        success: function(res) {
                            // If using DataTables:
                            if (typeof table !== 'undefined') {
                                table.ajax.reload(null, false);
                            } else {
                                location.reload();
                            }
                            showToast('Promo deleted successfully!', 'success');
                        },
                        error: function() {
                            alert('Failed to delete. Please try again.');
                        }
                    });
                });
            });

            // Ensure Masonry triggers after all images are fully loaded
            let $grid = $('#promo-grid');

            $grid.imagesLoaded(function() {
                $grid.masonry({
                    itemSelector: '.col-sm-3',
                    percentPosition: true
                });
            });
        });
    </script>
@endsection
