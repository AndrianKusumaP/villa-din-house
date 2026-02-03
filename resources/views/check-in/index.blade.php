@extends('layouts.app')
@section('title', 'Check In Tamu')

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
            <h3>Check In</h3>
            <p class="text-subtitle text-muted">Daftar tamu yang akan check in</p>
        </div>

        {{-- FILTER --}}
        <div class="card mb-3">
            <div class="card-body row g-2">
                <div class="col-md-4">
                    <label class="form-label">Lokasi</label>
                    <select id="filterLocation" class="form-select">
                        <option value="">Semua Lokasi</option>
                        @foreach ($locations as $l)
                            <option value="{{ $l->id }}">{{ $l->location_name }}</option>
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
                    <h5 class="card-title">Data Check In</h5>
                </div>

                <div class="card-body">
                    <div class="table-responsive datatable-minimal">
                        <table class="table" id="checkinTable">
                            <thead>
                                <tr>
                                    <th>No. Kamar</th>
                                    <th>Nama Tamu</th>
                                    <th>Tanggal Check In</th>
                                    <th>Tanggal Check Out</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reservations as $r)
                                    <tr>
                                        <td>{{ $r->room->name }}</td>
                                        <td>{{ $r->guest_name }}</td>
                                        <td>{{ $r->check_in }}</td>
                                        <td>{{ $r->check_out }}</td>
                                        <td>
                                            {{-- VIEW --}}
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

                                            {{-- CHECK IN --}}
                                            <button class="btn btn-sm btn-outline-success checkinBtn"
                                                data-id="{{ $r->id }}" data-guest="{{ $r->guest_name }}"
                                                data-room="{{ $r->room->name }}">
                                                <i class="bi bi-box-arrow-in-right"></i>
                                            </button>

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

    {{-- ============ MODAL DETAIL ============ --}}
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

    {{-- ============ MODAL CHECK IN ============ --}}
    <div class="modal fade" id="checkinModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" id="checkinForm" class="modal-content">
                @csrf
                <div class="modal-header bg-success">
                    <h5 class="modal-title white">Konfirmasi Check In</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><b>Tamu:</b> <span id="cGuest"></span></p>
                    <p><b>Kamar:</b> <span id="cRoom"></span></p>

                    <div class="mb-3">
                        <label>Waktu Check In</label>
                        <input type="time" name="check_in_time" class="form-control" required>
                    </div>

                    <p class="text-muted">Status akan berubah menjadi <b>checked-in</b>.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Konfirmasi</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {

            let table = $('#checkinTable').DataTable({
                responsive: true,
                pageLength: 10,
                order: [
                    [2, 'asc']
                ]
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
            // FILTER AJAX BY LOCATION
            // =======================
            function loadFiltered() {
                let loc = $('#filterLocation').val();
                let date = $('#filterDate').val();

                $.get("{{ route('checkin.filter') }}", {
                    location: loc,
                    check_in: date
                }, function(data) {

                    table.clear();

                    data.forEach(r => {
                        table.row.add([
                            r.room.name,
                            r.guest_name,
                            r.check_in,
                            r.check_out,
                            `
                            <button class="btn btn-sm btn-outline-info viewBtn"
                                data-id="${r.id}" data-guest="${r.guest_name}"
                                data-address="${r.address}" data-city="${r.city}"
                                data-country="${r.country}" data-phone="${r.phone}"
                                data-email="${r.email}" data-birth="${r.birth_date}"
                                data-gender="${r.gender}" data-room="${r.room.name}"
                                data-location="${r.room.location.location_name}"
                                data-checkin="${r.check_in}" data-checkout="${r.check_out}"
                                data-checkin-time="${r.check_in_time ? r.check_in_time.substring(0,5) : 'Belum diisi'}"
                                data-checkout-time="${r.check_out_time ? r.check_out_time.substring(0,5) : 'Belum diisi'}"
                                data-nights="${r.nights}" data-guests="${r.guests}"
                                data-special="${r.special_requests}"
                                data-status="${r.status}" data-payment="${r.payment_status}"
                                data-total="Rp ${Number(r.total_price).toLocaleString('id-ID')}"
                                data-booking="${r.booking_date}">
                                <i class="bi bi-eye"></i>
                            </button>

                            <button class="btn btn-sm btn-outline-success checkinBtn"
                                data-id="${r.id}"
                                data-guest="${r.guest_name}"
                                data-room="${r.room.name}">
                                <i class="bi bi-box-arrow-in-right"></i>
                            </button>
                            `
                        ]);
                    });

                    table.draw(false);
                });
            }

            $('#filterLocation, #filterDate').on('change', loadFiltered);

            // VIEW DETAILS
            $(document).on('click', '.viewBtn', function() {
                let btn = $(this);

                $('#vGuest').text(btn.data('guest'));
                $('#vAddress').text(btn.data('address'));
                $('#vCity').text(btn.data('city'));
                $('#vCountry').text(btn.data('country'));
                $('#vPhone').text(btn.data('phone'));
                $('#vEmail').text(btn.data('email'));
                $('#vBirth').text(btn.data('birth'));
                $('#vGender').text(btn.data('gender'));

                $('#vRoom').text(btn.data('room'));
                $('#vLocation').text(btn.data('location'));
                $('#vCheckin').text(btn.data('checkin'));
                $('#vCheckout').text(btn.data('checkout'));
                $('#vCheckinTime').text(btn.data('checkin-time'));
                $('#vCheckoutTime').text(btn.data('checkout-time'));
                $('#vNights').text(btn.data('nights') + ' malam');
                $('#vGuests').text(btn.data('guests'));
                $('#vSpecial').text(btn.data('special') || 'Tidak ada');

                $('#vStatus').text(btn.data('status'));
                $('#vPayment').text(btn.data('payment'));
                $('#vTotal').text(btn.data('total'));
                $('#vBooking').text(btn.data('booking'));

                $('#viewModal').modal('show');
            });

            // CHECK IN
            $(document).on('click', '.checkinBtn', function() {
                $('#cGuest').text($(this).data('guest'));
                $('#cRoom').text($(this).data('room'));
                $('#checkinForm').attr('action', '/check-in/' + $(this).data('id'));

                $('input[name="check_in_time"]').val('14:00');

                $('#checkinModal').modal('show');
            });

        });
    </script>
@endpush
