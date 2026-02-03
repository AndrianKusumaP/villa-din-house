@extends('layouts.app')
@section('title', 'Kelola Reservasi')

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
            <div class="page-title d-flex justify-content-between align-items-center">
                <div>
                    <h3>Form Reservasi</h3>
                    <p class="text-subtitle text-muted">Isi data tamu untuk melakukan reservasi kamar</p>
                </div>
                <a href="{{ url('/reservations') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Buat Reservasi
                </a>
            </div>
        </div>

        {{-- FILTER --}}
        <div class="card mb-3">
            <div class="card-body row g-2">
                <div class="col-md-4">
                    <label class="form-label">Lokasi</label>
                    <select id="filterLocation" class="form-select">
                        <option value="">Semua Lokasi</option>
                        @foreach ($locations as $l)
                            <option value="{{ $l->id }}" {{ request('location') == $l->id ? 'selected' : '' }}>
                                {{ $l->location_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Check In</label>
                    <input type="date" id="filterDate" class="form-control">
                </div>

                <div class="col-md-2">
                    <label class="form-label d-block">&nbsp;</label>
                    <button id="resetFilter" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </button>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Data Reservasi</h5>
                </div>

                <div class="card-body">
                    <div class="table-responsive datatable-minimal">
                        <table class="table" id="reservationsTable">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Kamar</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Status</th>
                                    <th>Pembayaran</th>
                                    <th>Total</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reservations as $r)
                                    <tr>
                                        <td>{{ $r->guest_name }}</td>
                                        <td>{{ $r->room->name }}</td>
                                        <td>{{ $r->check_in }}</td>
                                        <td>{{ $r->check_out }}</td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'confirmed' => 'bg-info',
                                                    'cancelled' => 'bg-danger',
                                                    'checked-in' => 'bg-primary',
                                                    'checked-out' => 'bg-success',
                                                ];
                                            @endphp
                                            <span class="badge {{ $statusColors[$r->status] ?? 'bg-secondary' }}">
                                                {{ ucfirst($r->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            @php
                                                $paymentColors = [
                                                    'unpaid' => 'bg-danger',
                                                    'paid' => 'bg-success',
                                                    'dp' => 'bg-warning',
                                                    'refund' => 'bg-secondary',
                                                ];
                                            @endphp
                                            <span class="badge {{ $paymentColors[$r->payment_status] ?? 'bg-secondary' }}">
                                                {{ ucfirst($r->payment_status) }}
                                            </span>
                                        </td>
                                        <td>Rp {{ number_format($r->total_price, 0, ',', '.') }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-info viewBtn"
                                                data-id="{{ $r->id }}" data-guest="{{ $r->guest_name }}"
                                                data-address="{{ $r->address }}" data-city="{{ $r->city }}"
                                                data-country="{{ $r->country }}" data-phone="{{ $r->phone }}"
                                                data-email="{{ $r->email }}" data-birth="{{ $r->birth_date }}"
                                                data-gender="{{ $r->gender }}" data-room="{{ $r->room->name }}"
                                                data-location="{{ $r->room->location->location_name }}"
                                                data-checkin="{{ $r->check_in }}" data-checkout="{{ $r->check_out }}"
                                                data-checkin-time="{{ $r->check_in_time ? date('H:i', strtotime($r->check_in_time)) : 'Belum diisi' }}"
                                                data-checkout-time="{{ $r->check_out_time ? date('H:i', strtotime($r->check_out_time)) : 'Belum diisi' }}"
                                                data-nights="{{ $r->nights }}" data-guests="{{ $r->guests }}"
                                                data-special="{{ $r->special_requests }}"
                                                data-status="{{ $r->status }}" data-payment="{{ $r->payment_status }}"
                                                data-total="Rp {{ number_format($r->total_price, 0, ',', '.') }}"
                                                data-booking="{{ $r->booking_date }}">
                                                <i class="bi bi-eye"></i>
                                            </button>

                                            <button class="btn btn-sm btn-outline-primary editBtn"
                                                data-id="{{ $r->id }}" data-guest="{{ $r->guest_name }}"
                                                data-address="{{ $r->address }}" data-city="{{ $r->city }}"
                                                data-country="{{ $r->country }}" data-phone="{{ $r->phone }}"
                                                data-email="{{ $r->email }}" data-birth="{{ $r->birth_date }}"
                                                data-gender="{{ $r->gender }}"
                                                data-special="{{ $r->special_requests }}"
                                                data-status="{{ $r->status }}" data-payment="{{ $r->payment_status }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>

                                            <form method="POST" action="{{ route('data-reservations.destroy', $r->id) }}"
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

    {{-- ============ VIEW MODAL ============ --}}
    <div class="modal fade" id="viewModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title white">Detail Reservasi</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6 class="text-primary">Informasi Tamu</h6>
                    <hr>
                    <div class="row">
                        <div class="col-md-6"><b>Nama:</b> <span id="vGuest"></span></div>
                        <div class="col-md-6"><b>Alamat:</b> <span id="vAddress"></span></div>
                        <div class="col-md-6"><b>Kota:</b> <span id="vCity"></span></div>
                        <div class="col-md-6"><b>Negara:</b> <span id="vCountry"></span></div>
                        <div class="col-md-6"><b>Telepon:</b> <span id="vPhone"></span></div>
                        <div class="col-md-6"><b>Email:</b> <span id="vEmail"></span></div>
                        <div class="col-md-6"><b>Tgl Lahir:</b> <span id="vBirth"></span></div>
                        <div class="col-md-6"><b>Gender:</b> <span id="vGender"></span></div>
                    </div>

                    <hr>
                    <h6 class="text-primary">Informasi Kamar</h6>
                    <div class="row">
                        <div class="col-md-6"><b>Kamar:</b> <span id="vRoom"></span></div>
                        <div class="col-md-6"><b>Lokasi:</b> <span id="vLocation"></span></div>
                        <div class="col-md-6"><b>Tanggal Check In:</b> <span id="vCheckin"></span></div>
                        <div class="col-md-6"><b>Waktu Check In:</b> <span id="vCheckinTime"></span></div>
                        <div class="col-md-6"><b>Tanggal Check Out:</b> <span id="vCheckout"></span></div>
                        <div class="col-md-6"><b>Waktu Check Out:</b> <span id="vCheckoutTime"></span></div>
                        <div class="col-md-6"><b>Durasi:</b> <span id="vNights"></span></div>
                        <div class="col-md-6"><b>Jumlah Tamu:</b> <span id="vGuests"></span></div>
                        <div class="col-md-12">
                            <b>Permintaan Khusus:</b>
                            <div id="vSpecial" class="mt-1 p-2 rounded"></div>
                        </div>
                    </div>

                    <hr>
                    <h6 class="text-primary">Informasi Pembayaran</h6>
                    <div class="row">
                        <div class="col-md-6"><b>Status Reservasi:</b> <span id="vStatus"></span></div>
                        <div class="col-md-6"><b>Status Pembayaran:</b> <span id="vPayment"></span></div>
                        <div class="col-md-6"><b>Total Biaya:</b> <span id="vTotal"></span></div>
                        <div class="col-md-6"><b>Tanggal Reservasi:</b> <span id="vBooking"></span></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- ============ EDIT MODAL ============ --}}
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form method="POST" id="editForm" class="modal-content">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Reservasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3">
                    <h6 class="text-primary">Informasi Tamu</h6>

                    <div class="col-md-6">
                        <label>Nama</label>
                        <input type="text" id="eGuest" name="guest_name" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label>Alamat</label>
                        <input type="text" id="eAddress" name="address" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label>Kota</label>
                        <input type="text" id="eCity" name="city" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label>Negara</label>
                        <input type="text" id="eCountry" name="country" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label>Telepon</label>
                        <input type="text" id="ePhone" name="phone" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label>Email</label>
                        <input type="email" id="eEmail" name="email" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label>Tgl Lahir</label>
                        <input type="date" id="eBirth" name="birth_date" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label>Gender</label>
                        <select id="eGender" name="gender" class="form-select">
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>

                    <hr>

                    <h6 class="text-primary">Informasi Kamar</h6>

                    <div class="col-md-12">
                        <label>Permintaan Khusus</label>
                        <textarea id="eSpecial" name="special_requests" class="form-control" rows="3"></textarea>
                    </div>

                    <hr>

                    <h6 class="text-primary">Informasi Pembayaran</h6>

                    <div class="col-md-6">
                        <label>Status Reservasi</label>
                        <select id="eStatus" name="status" class="form-select">
                            @foreach (['confirmed', 'cancelled', 'checked-in', 'checked-out'] as $s)
                                <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label>Status Pembayaran</label>
                        <select id="ePayment" name="payment_status" class="form-select">
                            @foreach (['unpaid', 'dp', 'paid', 'refund'] as $p)
                                <option value="{{ $p }}">{{ ucfirst($p) }}</option>
                            @endforeach
                        </select>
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
        $(document).ready(function() {

            // =======================
            // INIT DATATABLE
            // =======================
            let table = $('#reservationsTable').DataTable({
                responsive: true,
                autoWidth: false,
                pageLength: 10,
                order: [
                    [2, 'desc']
                ] // Order by check-in date descending
            });

            // =======================
            // RESET FILTER
            // =======================
            $('#resetFilter').on('click', function(e) {
                e.preventDefault();
                $('#filterLocation').val('');
                $('#filterDate').val('');
                loadFiltered();
            });

            // =======================
            // FILTER AJAX
            // =======================
            function loadFiltered() {
                let loc = $('#filterLocation').val();
                let date = $('#filterDate').val();

                $.get("{{ route('data-reservations.filter') }}", {
                    location: loc,
                    check_in: date
                }, function(data) {

                    table.clear();

                    data.forEach(r => {
                        table.row.add([
                            r.guest_name,
                            r.room.name,
                            r.check_in,
                            r.check_out,
                            `<span class="badge bg-info">${r.status}</span>`,
                            `<span class="badge bg-success">${r.payment_status}</span>`,
                            `Rp ${Number(r.total_price).toLocaleString('id-ID')}`,
                            `
                    <button class="btn btn-sm btn-outline-info viewBtn"
                        data-id="${r.id}"
                        data-guest="${r.guest_name}"
                        data-address="${r.address}"
                        data-city="${r.city}"
                        data-country="${r.country}"
                        data-phone="${r.phone}"
                        data-email="${r.email}"
                        data-birth="${r.birth_date}"
                        data-gender="${r.gender}"
                        data-room="${r.room.name}"
                        data-location="${r.room.location.location_name}"
                        data-checkin="${r.check_in}"
                        data-checkout="${r.check_out}"
                        data-checkin-time="${r.check_in_time ? r.check_in_time.substring(0,5) : 'Belum diisi'}"
                        data-checkout-time="${r.check_out_time ? r.check_out_time.substring(0,5) : 'Belum diisi'}"
                        data-nights="${r.nights}"
                        data-guests="${r.guests}"
                        data-special="${r.special_requests}"
                        data-status="${r.status}"
                        data-payment="${r.payment_status}"
                        data-total="Rp ${Number(r.total_price).toLocaleString('id-ID')}"
                        data-booking="${r.booking_date}">
                        <i class="bi bi-eye"></i>
                    </button>

                    <button class="btn btn-sm btn-outline-primary editBtn"
                        data-id="${r.id}"
                        data-guest="${r.guest_name}"
                        data-address="${r.address}"
                        data-city="${r.city}"
                        data-country="${r.country}"
                        data-phone="${r.phone}"
                        data-email="${r.email}"
                        data-birth="${r.birth_date}"
                        data-gender="${r.gender}"
                        data-special="${r.special_requests}"
                        data-status="${r.status}"
                        data-payment="${r.payment_status}">
                        <i class="bi bi-pencil"></i>
                    </button>

                    <form method="POST" action="/data-reservations/${r.id}" class="d-inline deleteForm">
                        @csrf
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="button" class="btn btn-sm btn-outline-danger deleteBtn">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                    `
                        ]);
                    });

                    table.draw(false);
                });
            }

            $('#filterLocation, #filterDate').on('change', loadFiltered);

            // =======================
            // EVENT DELEGATION
            // =======================
            $(document).on('click', '.viewBtn', function() {
                let btn = $(this);

                // Informasi Tamu
                $('#vGuest').text(btn.data('guest'));
                $('#vAddress').text(btn.data('address'));
                $('#vCity').text(btn.data('city'));
                $('#vCountry').text(btn.data('country'));
                $('#vPhone').text(btn.data('phone'));
                $('#vEmail').text(btn.data('email'));
                $('#vBirth').text(btn.data('birth'));
                $('#vGender').text(btn.data('gender'));

                // Informasi Kamar
                $('#vRoom').text(btn.data('room'));
                $('#vLocation').text(btn.data('location'));
                $('#vCheckin').text(btn.data('checkin'));
                $('#vCheckout').text(btn.data('checkout'));
                $('#vCheckinTime').text(btn.data('checkin-time'));
                $('#vCheckoutTime').text(btn.data('checkout-time'));
                $('#vNights').text(btn.data('nights') + ' malam');
                $('#vGuests').text(btn.data('guests'));

                // Permintaan Khusus
                let special = btn.data('special') || 'Tidak ada permintaan khusus';
                $('#vSpecial').text(special);

                // Informasi Pembayaran
                $('#vStatus').text(btn.data('status'));
                $('#vPayment').text(btn.data('payment'));
                $('#vTotal').text(btn.data('total'));
                $('#vBooking').text(btn.data('booking'));

                // Tampilkan modal
                $('#viewModal').modal('show');
            });

            $(document).on('click', '.editBtn', function() {
                let btn = $(this);
                let id = btn.data('id');

                $('#editForm').attr('action', '/data-reservations/' + id);

                // Isi data tamu
                $('#eGuest').val(btn.data('guest'));
                $('#eAddress').val(btn.data('address'));
                $('#eCity').val(btn.data('city'));
                $('#eCountry').val(btn.data('country'));
                $('#ePhone').val(btn.data('phone'));
                $('#eEmail').val(btn.data('email'));
                $('#eBirth').val(btn.data('birth'));
                $('#eGender').val(btn.data('gender'));
                $('#eSpecial').val(btn.data('special'));

                // Isi status
                $('#eStatus').val(btn.data('status'));
                $('#ePayment').val(btn.data('payment'));

                $('#editModal').modal('show');
            });

            // DELETE
            $(document).on('click', '.deleteBtn', function(e) {
                e.preventDefault();
                let form = $(this).closest('form');

                Swal.fire({
                    title: 'Yakin hapus?',
                    text: "Data reservasi akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
                }).then(r => {
                    if (r.isConfirmed) form.submit();
                });
            });

        });
    </script>
@endpush
