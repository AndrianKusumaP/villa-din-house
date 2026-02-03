@extends('layouts.app')
@section('title', 'Extend Stay')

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
        @if (session('error'))
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: @json(session('error')),
                        showConfirmButton: true
                    });
                });
            </script>
        @endif
    @endpush

    <div class="page-heading">
        <div class="page-title">
            <h3>Extend Stay</h3>
            <p class="text-subtitle text-muted">Daftar tamu yang sedang menginap dan dapat memperpanjang masa inap</p>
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
                    <label class="form-label">Tanggal Check Out</label>
                    <input type="date" id="filterDate" class="form-control" placeholder="Filter berdasarkan check out">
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
                    <h5 class="card-title">Data Tamu Menginap</h5>
                </div>

                <div class="card-body">
                    <div class="table-responsive datatable-minimal">
                        <table class="table" id="extendTable">
                            <thead>
                                <tr>
                                    <th>Kamar</th>
                                    <th>Nama Tamu</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Durasi</th>
                                    <th>Total</th>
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
                                        <td>{{ $r->nights }} malam</td>
                                        <td>Rp {{ number_format($r->total_price, 0, ',', '.') }}</td>
                                        <td>
                                            {{-- VIEW --}}
                                            <button class="btn btn-sm btn-outline-info viewBtn"
                                                data-id="{{ $r->id }}" data-guest="{{ $r->guest_name }}"
                                                data-address="{{ $r->address }}" data-city="{{ $r->city }}"
                                                data-country="{{ $r->country }}" data-phone="{{ $r->phone }}"
                                                data-email="{{ $r->email }}" data-birth="{{ $r->birth_date }}"
                                                data-gender="{{ $r->gender }}" data-room="{{ $r->room->name }}"
                                                data-location="{{ $r->room->location->location_name ?? '-' }}"
                                                data-checkin="{{ $r->check_in }}" data-checkout="{{ $r->check_out }}"
                                                data-checkin-time="{{ $r->check_in_time ? date('H:i', strtotime($r->check_in_time)) : 'Belum diisi' }}"
                                                data-checkout-time="{{ $r->check_out_time ? date('H:i', strtotime($r->check_out_time)) : 'Belum diisi' }}"
                                                data-nights="{{ $r->nights }}" data-guests="{{ $r->guests }}"
                                                data-special="{{ $r->special_requests }}"
                                                data-status="{{ $r->status }}" data-payment="{{ $r->payment_status }}"
                                                data-total="Rp {{ number_format($r->total_price, 0, ',', '.') }}"
                                                data-booking="{{ $r->booking_date }}"
                                                data-price="{{ $r->room->price_per_night }}">
                                                <i class="bi bi-eye"></i>
                                            </button>

                                            {{-- EXTEND --}}
                                            <button class="btn btn-sm btn-outline-warning extendBtn"
                                                data-id="{{ $r->id }}" data-guest="{{ $r->guest_name }}"
                                                data-room="{{ $r->room->name }}" data-checkout="{{ $r->check_out }}"
                                                data-price="{{ $r->room->price_per_night }}"
                                                data-total="{{ $r->total_price }}" data-nights="{{ $r->nights }}">
                                                <i class="bi bi-clock-history"></i>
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

    {{-- ================= MODAL DETAIL ================= --}}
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
                        <div class="col-md-6"><b>Tgl Check In:</b> <span id="vCheckin"></span></div>
                        <div class="col-md-6"><b>Jam Check In:</b> <span id="vCheckinTime"></span></div>
                        <div class="col-md-6"><b>Tgl Check Out:</b> <span id="vCheckout"></span></div>
                        <div class="col-md-6"><b>Jam Check Out:</b> <span id="vCheckoutTime"></span></div>
                        <div class="col-md-6"><b>Durasi:</b> <span id="vNights"></span></div>
                        <div class="col-md-6"><b>Tamu:</b> <span id="vGuests"></span></div>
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
                        <div class="col-md-6"><b>Harga per Malam:</b> Rp <span id="vPrice"></span></div>
                        <div class="col-md-6"><b>Tanggal Reservasi:</b> <span id="vBooking"></span></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= MODAL EXTEND ================= --}}
    <div class="modal fade" id="extendModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" id="extendForm" class="modal-content">
                @csrf
                <div class="modal-header bg-warning">
                    <h5 class="modal-title white">Extend Stay</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><b>Tamu:</b> <span id="xGuest"></span></p>
                    <p><b>Kamar:</b> <span id="xRoom"></span></p>
                    <p><b>Harga per Malam:</b> Rp <span id="xPrice"></span></p>
                    <p><b>Durasi Saat Ini:</b> <span id="xCurrentNights"></span> malam</p>
                    <p><b>Check Out Saat Ini:</b> <span id="xOld"></span></p>
                    <p><b>Total Saat Ini:</b> Rp <span id="xCurrentTotal"></span></p>

                    <div class="mb-3">
                        <label>Check Out Baru <span class="text-danger">*</span></label>
                        <input type="date" name="new_check_out" id="newCheckOut" class="form-control" required>
                        <small class="text-muted">Harus setelah tanggal {{ date('Y-m-d') }}</small>
                    </div>

                    <div class="alert alert-info">
                        <p><b>Informasi Extend:</b></p>
                        <p><b>Tambahan Malam:</b> <span id="xAdditionalNights">0</span> malam</p>
                        <p><b>Biaya Tambahan:</b> Rp <span id="xAdditionalCost">0</span></p>
                        <p><b>Durasi Baru:</b> <span id="xNewNights">0</span> malam</p>
                        <p><b>Total Biaya Baru:</b> Rp <span id="xNewTotal">0</span></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Konfirmasi Extend</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            let table = $('#extendTable').DataTable({
                responsive: true,
                pageLength: 10,
                order: [
                    [3, 'asc'] // Urutkan berdasarkan check out
                ],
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

                $.get("{{ route('extend.filter') }}", {
                    location: loc,
                    check_out: date
                }, function(data) {
                    table.clear();

                    data.forEach(r => {
                        table.row.add([
                            r.room.name,
                            r.guest_name,
                            r.check_in,
                            r.check_out,
                            r.nights + ' malam',
                            'Rp ' + Number(r.total_price).toLocaleString('id-ID'),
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
                                data-location="${r.room.location ? r.room.location.location_name : '-'}"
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
                                data-booking="${r.booking_date}"
                                data-price="${r.room.price_per_night}">
                                <i class="bi bi-eye"></i>
                            </button>

                            <button class="btn btn-sm btn-outline-warning extendBtn"
                                data-id="${r.id}"
                                data-guest="${r.guest_name}"
                                data-room="${r.room.name}"
                                data-checkout="${r.check_out}"
                                data-price="${r.room.price_per_night}"
                                data-total="${r.total_price}"
                                data-nights="${r.nights}">
                                <i class="bi bi-clock-history"></i>
                            </button>
                            `
                        ]);
                    });

                    table.draw(false);
                });
            }

            $('#filterLocation, #filterDate').on('change', loadFiltered);

            // =======================
            // VIEW DETAILS
            // =======================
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
                $('#vPrice').text(Number(btn.data('price')).toLocaleString('id-ID'));
                $('#vBooking').text(btn.data('booking'));

                $('#viewModal').modal('show');
            });

            // =======================
            // EXTEND STAY
            // =======================
            $(document).on('click', '.extendBtn', function() {
                const btn = $(this);
                const oldCheckOut = btn.data('checkout');
                const pricePerNight = parseInt(btn.data('price'));
                const currentTotal = parseInt(btn.data('total'));
                const currentNights = parseInt(btn.data('nights'));

                // Set data modal
                $('#xGuest').text(btn.data('guest'));
                $('#xRoom').text(btn.data('room'));
                $('#xPrice').text(pricePerNight.toLocaleString('id-ID'));
                $('#xCurrentNights').text(currentNights);
                $('#xOld').text(oldCheckOut);
                $('#xCurrentTotal').text(currentTotal.toLocaleString('id-ID'));

                // Set action form
                $('#extendForm').attr('action', '/extend/' + btn.data('id'));

                // Set min date for new check out (besok dari check out lama)
                const oldDate = new Date(oldCheckOut);
                const tomorrow = new Date(oldDate);
                tomorrow.setDate(tomorrow.getDate() + 1);
                const minDate = tomorrow.toISOString().split('T')[0];

                // Set max date (opsional, 30 hari dari sekarang)
                const maxDate = new Date();
                maxDate.setDate(maxDate.getDate() + 30);
                const maxDateStr = maxDate.toISOString().split('T')[0];

                $('#newCheckOut').attr('min', minDate);
                $('#newCheckOut').attr('max', maxDateStr);
                $('#newCheckOut').val(minDate); // Set default to tomorrow

                // Calculate initial extension
                calculateExtension(oldCheckOut, minDate, pricePerNight, currentTotal, currentNights);

                $('#extendModal').modal('show');
            });

            // Calculate extension when date changes
            $('#newCheckOut').on('change', function() {
                const oldCheckOut = $('#xOld').text();
                const newCheckOut = $(this).val();
                const pricePerNight = parseInt($('#xPrice').text().replace(/\./g, ''));
                const currentTotal = parseInt($('#xCurrentTotal').text().replace(/\./g, ''));
                const currentNights = parseInt($('#xCurrentNights').text());

                calculateExtension(oldCheckOut, newCheckOut, pricePerNight, currentTotal, currentNights);
            });

            function calculateExtension(oldDateStr, newDateStr, pricePerNight, currentTotal, currentNights) {
                const oldDate = new Date(oldDateStr);
                const newDate = new Date(newDateStr);

                // Validate new date
                if (newDate <= oldDate) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Tanggal tidak valid',
                        text: 'Tanggal check out baru harus setelah tanggal check out lama'
                    });
                    return;
                }

                // Calculate additional nights
                const diffTime = newDate.getTime() - oldDate.getTime();
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                const additionalNights = diffDays;
                const additionalCost = additionalNights * pricePerNight;
                const newNights = currentNights + additionalNights;
                const newTotal = currentTotal + additionalCost;

                // Update display
                $('#xAdditionalNights').text(additionalNights);
                $('#xAdditionalCost').text(additionalCost.toLocaleString('id-ID'));
                $('#xNewNights').text(newNights);
                $('#xNewTotal').text(newTotal.toLocaleString('id-ID'));
            }

            // =======================
            // KONFIRMASI SUBMIT EXTEND
            // =======================
            $('#extendForm').on('submit', function(e) {
                e.preventDefault();

                const nights = $('#xAdditionalNights').text();
                const cost = $('#xAdditionalCost').text();
                const newOut = $('#newCheckOut').val();

                Swal.fire({
                    title: 'Konfirmasi Extend ?',
                    html: `
                        <p>Check out baru: <b>${newOut}</b></p>
                        <p>Tambahan malam: <b>${nights} malam</b></p>
                        <p>Biaya tambahan: <b>Rp ${cost}</b></p>
                        `,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Extend',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        e.target.submit();
                    }
                });
            });

        });
    </script>
@endpush
