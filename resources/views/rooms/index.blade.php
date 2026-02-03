@extends('layouts.app')
@section('title', 'Kelola Kamar')

@section('content')
    @push('js')
        @if (session('success'))
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: @json(session('success')),
                        timer: 2000,
                        showConfirmButton: true
                    });
                });
            </script>
        @endif
    @endpush

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6">
                    <h3>Kelola Kamar</h3>
                    <p class="text-subtitle text-muted">Manajemen data kamar</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="card-title">Data Kamar</h5>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRoomModal">
                        <i class="fa fa-plus"></i> Tambah
                    </button>
                </div>

                <div class="card-body">
                    <div class="table-responsive datatable-minimal">
                        <table class="table" id="roomsTable">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Tipe</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th>Lokasi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rooms as $room)
                                    <tr data-id="{{ $room->id }}" data-status="{{ $room->status }}"
                                        data-location="{{ $room->location_id }}" data-capacity="{{ $room->capacity }}"
                                        data-facilities="{{ $room->facilities }}">

                                        <td>{{ $room->name }}</td>
                                        <td>{{ $room->type }}</td>
                                        <td>{{ number_format($room->price_per_night, 0, ',', '.') }}</td>
                                        <td>
                                            <span
                                                class="badge bg-{{ $room->status == 'available' ? 'success' : ($room->status == 'occupied' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($room->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $room->location->location_name }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-info viewBtn">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-primary editBtn">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form method="POST" action="{{ route('rooms.destroy', $room->id) }}"
                                                class="d-inline deleteForm">
                                                @csrf @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-outline-danger deleteBtn">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- MODAL VIEW --}}
    <div class="modal fade" id="viewRoomModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Kamar</h5> <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="card shadow-sm border-0">
                        <div class="card-header fw-semibold text-body"> Informasi Kamar </div>
                        <div class="card-body">
                            <div class="row gy-3">
                                <div class="col-md-6"> <small class="fw-semibold text-body-secondary">Nama</small>
                                    <div id="vName" class="fw-semibold text-body"></div>
                                    <hr class="my-2">
                                </div>
                                <div class="col-md-6"> <small class="fw-semibold text-body-secondary">Tipe</small>
                                    <div id="vType" class="fw-semibold text-body"></div>
                                    <hr class="my-2">
                                </div>
                                <div class="col-md-6"> <small class="fw-semibold text-body-secondary">Harga</small>
                                    <div id="vPrice" class="fw-semibold text-body"></div>
                                    <hr class="my-2">
                                </div>
                                <div class="col-md-6"> <small class="fw-semibold text-body-secondary">Status</small>
                                    <div id="vStatus" class="fw-semibold text-body"></div>
                                    <hr class="my-2">
                                </div>
                                <div class="col-md-6"> <small class="fw-semibold text-body-secondary">Lokasi</small>
                                    <div id="vLocation" class="fw-semibold text-body"></div>
                                    <hr class="my-2">
                                </div>
                                <div class="col-md-6"> <small class="fw-semibold text-body-secondary">Kapasitas</small>
                                    <div id="vCapacity" class="fw-semibold text-body"></div>
                                    <hr class="my-2">
                                </div>
                                <div class="col-12"> <small class="fw-semibold text-body-secondary">Fasilitas</small>
                                    <div id="vFacilities" class="fw-semibold text-body"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer"> <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button> </div>
            </div>
        </div>
    </div>

    {{-- ADD --}}
    <div class="modal fade" id="addRoomModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form method="POST" action="{{ route('rooms.store') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kamar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Nama</label>
                            <input name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Tipe</label>
                            <select name="type" class="form-select">
                                <option>Standard</option>
                                <option>Superior</option>
                                <option>Deluxe</option>
                                <option>Suite</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Harga</label>
                            <input name="price_per_night" type="number" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Status</label>
                            <select name="status" class="form-select">
                                <option value="available">Available</option>
                                <option value="occupied">Occupied</option>
                                <option value="maintenance">Maintenance</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Lokasi</label>
                            <select name="location_id" class="form-select">
                                @foreach ($locations as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->location_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Kapasitas</label>
                            <input name="capacity" type="number" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Fasilitas</label>
                        <textarea name="facilities" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- EDIT --}}
    <div class="modal fade" id="editRoomModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form method="POST" id="editForm" class="modal-content">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kamar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="eId">

                    <div class="row">
                        <div class="col-md-6 mb-3"><label>Nama</label><input id="eName" name="name"
                                class="form-control"></div>
                        <div class="col-md-6 mb-3"><label>Tipe</label><input id="eType" name="type"
                                class="form-control"></div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3"><label>Harga</label><input id="ePrice" name="price_per_night"
                                class="form-control"></div>
                        <div class="col-md-6 mb-3"><label>Status</label>
                            <select id="eStatus" name="status" class="form-select">
                                <option value="available">Available</option>
                                <option value="occupied">Occupied</option>
                                <option value="maintenance">Maintenance</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3"><label>Lokasi</label>
                            <select id="eLocation" name="location_id" class="form-select">
                                @foreach ($locations as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->location_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3"><label>Kapasitas</label><input id="eCapacity" name="capacity"
                                class="form-control"></div>
                    </div>

                    <div class="mb-3"><label>Fasilitas</label>
                        <textarea id="eFacilities" name="facilities" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(function() {
            let table = $('#roomsTable').DataTable();

            $('.viewBtn').click(function() {
                let tr = $(this).closest('tr');
                let tds = tr.find('td');

                $('#vName').text(tds.eq(0).text());
                $('#vType').text(tds.eq(1).text());
                $('#vPrice').text(tds.eq(2).text());
                $('#vStatus').text(tds.eq(3).text());
                $('#vLocation').text(tds.eq(4).text());
                $('#vCapacity').text(tr.data('capacity'));
                $('#vFacilities').text(tr.data('facilities'));

                $('#viewRoomModal').modal('show');
            });

            $('.editBtn').on('click', function() {
                let tr = $(this).closest('tr');
                let tds = tr.find('td');
                let id = tr.data('id');

                $('#editForm').attr('action', '/rooms/' + id);

                $('#eName').val(tds.eq(0).text());
                $('#eType').val(tds.eq(1).text());
                $('#ePrice').val(tds.eq(2).text().replace(/\./g, ''));
                $('#eStatus').val(tr.data('status'));
                $('#eLocation').val(tr.data('location'));
                $('#eCapacity').val(tr.data('capacity'));
                $('#eFacilities').val(tr.data('facilities'));

                $('#editRoomModal').modal('show');
            });
        });

        $('.deleteBtn').on('click', function(e) {
            e.preventDefault();
            let form = $(this).closest('form');

            Swal.fire({
                title: 'Yakin hapus?',
                text: "Data kamar akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    </script>
@endpush
