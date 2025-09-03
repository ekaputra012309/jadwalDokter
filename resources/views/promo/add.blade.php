@extends('layouts.app')

@section('title', $title)

@section('content')
    <h2>{{ $title }}</h2>

    <div class="row mt-4">
        <div class="col-12 col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Input {{ $title }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('promo.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @auth
                            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                        @endauth

                        <!-- Periode Tanggal -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="tgl_awal" class="form-label">Periode Tanggal</label>
                                <div class="input-group">
                                    <input type="date" class="form-control" name="tgl_awal" required>
                                    <span class="input-group-text">s/d</span>
                                    <input type="date" class="form-control" name="tgl_akhir" required>
                                </div>
                            </div>
                        </div>

                        <!-- Gambar + Keterangan Table -->
                        <div class="mb-3">
                            <label class="form-label">Gambar & Keterangan</label>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle" id="input-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 35%">Gambar</th>
                                            <th style="width: 50%">Keterangan</th>
                                            <th style="width: 15%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="input-wrapper">
                                        <!-- Dynamic rows inserted here -->
                                    </tbody>
                                </table>
                            </div>
                            <button type="button" class="btn btn-outline-primary" onclick="addInput()">+ Tambah Gambar &
                                Keterangan</button>
                        </div>

                        <!-- Submit -->
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('promo.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function addInput() {
            const wrapper = document.getElementById('input-wrapper');

            const row = document.createElement('tr');
            row.innerHTML = `
                <td>
                    <input type="file" class="form-control" name="gambar[]" required>
                </td>
                <td>
                    <input type="text" class="form-control" name="keterangan[]" placeholder="Masukkan keterangan" >
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove()">Hapus</button>
                </td>
            `;

            wrapper.appendChild(row);
        }
    </script>
@endpush
