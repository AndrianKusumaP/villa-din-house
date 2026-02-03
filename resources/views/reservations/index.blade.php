@extends('layouts.app')
@section('title', 'Form Reservasi')

@section('content')
    @push('js')
        @if (session('error'))
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: @json(session('error')),
                    });
                });
            </script>
        @endif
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
        <div class="page-title d-flex justify-content-between align-items-center">
            <div>
                <h3>Form Reservasi</h3>
                <p class="text-subtitle text-muted">Isi data tamu untuk melakukan reservasi kamar</p>
            </div>
            <a href="{{ url('/data-reservations') }}" class="btn btn-outline-primary">
                <i class="fas fa-list"></i> Lihat Data Reservasi
            </a>
        </div>

        <form action="{{ url('/reservations') }}" method="POST">
            @csrf

            <div class="row mt-3">
                <!-- ================= LEFT ================= -->
                <div class="col-lg-8">

                    {{-- INFORMASI PRIBADI --}}
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5><i class="bi bi-person"></i> Informasi Pribadi</h5>
                        </div>
                        <div class="card-body row">

                            <div class="col-md-6 mb-3">
                                <label>Nama Lengkap *</label>
                                <input name="guest_name" value="{{ old('guest_name') }}" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Telepon *</label>
                                <input name="phone" value="{{ old('phone') }}" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Email *</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control"
                                    required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Tanggal Lahir *</label>
                                <input type="date" name="birth_date" value="{{ old('birth_date') }}" class="form-control"
                                    required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Jenis Kelamin *</label>
                                <select name="gender" class="form-select" required>
                                    <option value="">Pilih</option>
                                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Laki-laki
                                    </option>
                                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Perempuan
                                    </option>
                                </select>
                            </div>

                            <div class="col-12 mb-3">
                                <label>Alamat Lengkap *</label>
                                <textarea name="address" class="form-control" required>{{ old('address') }}</textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Kota *</label>
                                <input name="city" value="{{ old('city') }}" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Negara *</label>
                                <input name="country" value="{{ old('country', 'Indonesia') }}" class="form-control"
                                    required>
                            </div>

                        </div>
                    </div>

                    {{-- DOKUMEN --}}
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5><i class="bi bi-card-text"></i> Informasi Dokumen</h5>
                        </div>
                        <div class="card-body row">

                            <div class="col-md-6 mb-3">
                                <label>Jenis Dokumen *</label>
                                <select name="document_type" class="form-select" required>
                                    <option value="">Pilih</option>
                                    <option value="ktp" {{ old('document_type') == 'ktp' ? 'selected' : '' }}>KTP
                                    </option>
                                    <option value="passport" {{ old('document_type') == 'passport' ? 'selected' : '' }}>
                                        Passport
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Nomor Dokumen *</label>
                                <input name="document_number" value="{{ old('document_number') }}" class="form-control"
                                    required>
                            </div>

                        </div>
                    </div>

                    {{-- MENGINAP --}}
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="bi bi-calendar"></i> Informasi Menginap</h5>
                        </div>
                        <div class="card-body row">

                            <div class="col-md-6 mb-3">
                                <label>Tanggal Check-in *</label>
                                <input type="date" id="check_in" name="check_in"
                                    value="{{ old('check_in', $checkIn ?? '') }}" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Tanggal Check-out *</label>
                                <input type="date" id="check_out" name="check_out"
                                    value="{{ old('check_out', $checkOut ?? '') }}" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Jumlah Tamu *</label>
                                <input type="number" name="guests" value="{{ old('guests') }}" class="form-control"
                                    min="1" max="2" required>
                            </div>

                            <div class="col-12 mb-3">
                                <label>Permintaan Khusus</label>
                                <textarea name="special_requests" class="form-control">{{ old('special_requests') }}</textarea>
                            </div>

                        </div>
                    </div>

                </div>

                <!-- ================= RIGHT ================= -->
                <div class="col-lg-4">

                    <div class="card mb-3">
                        <div class="card-header">
                            <h5><i class="bi bi-door-open"></i> Pemilihan Kamar</h5>
                        </div>
                        <div class="card-body text-center">
                            <input type="hidden" id="room_id" name="room_id"
                                value="{{ old('room_id', $selectedRoom ?? '') }}">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#roomModal">
                                <i class="bi bi-search"></i> Pilih Kamar
                            </button>
                            <p id="roomName" class="mt-2 text-muted">
                                {{ old('room_id') ? 'Kamar dipilih' : 'Belum dipilih' }}
                            </p>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5><i class="bi bi-cash"></i> Informasi Pembayaran</h5>
                        </div>
                        <div class="card-body">

                            <label>Status Pembayaran *</label>
                            <select name="payment_status" class="form-select mb-3">
                                <option value="unpaid" {{ old('payment_status') == 'unpaid' ? 'selected' : '' }}>Unpaid
                                </option>
                                <option value="paid" {{ old('payment_status') == 'paid' ? 'selected' : '' }}>Paid
                                </option>
                            </select>

                            <div class="border rounded p-3">
                                <p>Harga / Malam: <b id="priceText">Rp 0</b></p>
                                <p>Jumlah Malam: <b id="nightsText">0</b></p>
                                <p>Total Harga: <b id="totalText">Rp 0</b></p>

                                <input type="hidden" id="price">
                                <input type="hidden" id="nights" name="nights" value="{{ old('nights') }}">
                                <input type="hidden" id="total_price" name="total_price"
                                    value="{{ old('total_price') }}">
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <button class="btn btn-primary w-100 mt-4">
                <i class="bi bi-send"></i> Submit Reservasi
            </button>

        </form>
    </div>

    {{-- MODAL --}}
    <div class="modal fade" id="roomModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Pilih Kamar</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row">
                    @foreach ($rooms as $room)
                        <div class="col-md-4 mb-3">
                            <div
                                class="card shadow-sm room-card {{ ($selectedRoom ?? null) == $room->id ? 'border border-primary' : '' }}">
                                <div class="card-body">
                                    <h5>{{ $room->name }}</h5>
                                    <p>{{ $room->type }} | {{ $room->location->location_name }}</p>
                                    <p class="fw-bold">Rp {{ number_format($room->price_per_night) }}</p>

                                    <button type="button"
                                        class="btn btn-sm chooseRoom
                                        {{ ($selectedRoom ?? null) == $room->id ? 'btn-success' : 'btn-primary' }}"
                                        data-id="{{ $room->id }}" data-name="{{ $room->name }}"
                                        data-price="{{ $room->price_per_night }}">
                                        {{ ($selectedRoom ?? null) == $room->id ? 'Dipilih' : 'Pilih' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        let price = 0;

        const room_id = document.getElementById('room_id');
        const roomName = document.getElementById('roomName');
        const priceText = document.getElementById('priceText');
        const nightsText = document.getElementById('nightsText');
        const totalText = document.getElementById('totalText');
        const roomModal = document.getElementById('roomModal');

        const check_in = document.getElementById('check_in');
        const check_out = document.getElementById('check_out');

        /* =====================
           SET SELECTED ROOM
           ===================== */
        function setSelectedRoom(btn) {

            // reset semua card
            document.querySelectorAll('.room-card').forEach(card => {
                card.classList.remove('border', 'border-primary');
            });

            document.querySelectorAll('.chooseRoom').forEach(b => {
                b.classList.remove('btn-success');
                b.classList.add('btn-primary');
                b.innerText = 'Pilih';
            });

            // aktifkan yg dipilih
            const card = btn.closest('.room-card');
            card.classList.add('border', 'border-primary');

            btn.classList.remove('btn-primary');
            btn.classList.add('btn-success');
            btn.innerText = 'Dipilih';

            // set data ke form
            price = parseInt(btn.dataset.price);
            room_id.value = btn.dataset.id;
            roomName.innerText = btn.dataset.name;
            priceText.innerText = 'Rp ' + price.toLocaleString();

            calc();
        }

        /* =====================
           PILIH KAMAR MANUAL
           ===================== */
        document.querySelectorAll('.chooseRoom').forEach(btn => {
            btn.addEventListener('click', function() {
                setSelectedRoom(this);
                bootstrap.Modal.getInstance(roomModal).hide();
            });
        });

        /* =====================
           AUTO SELECT (DARI CEK KAMAR)
           ===================== */
        document.addEventListener('DOMContentLoaded', () => {
            const selected = @json($selectedRoom ?? null);

            if (selected) {
                document.querySelectorAll('.chooseRoom').forEach(btn => {
                    if (btn.dataset.id == selected) {
                        setSelectedRoom(btn);
                    }
                });
            }
        });

        /* =====================
           VALIDASI TANGGAL
           ===================== */
        check_in.addEventListener('change', function() {
            if (this.value) {
                check_out.min = this.value;
                if (check_out.value && check_out.value < this.value) {
                    check_out.value = '';
                    nightsText.innerText = 0;
                    totalText.innerText = 'Rp 0';
                }
            }
            calc();
        });

        check_out.addEventListener('change', calc);

        /* =====================
           HITUNG MALAM
           ===================== */
        function calc() {
            if (!check_in.value || !check_out.value || price === 0) return;

            let ci = new Date(check_in.value);
            let co = new Date(check_out.value);

            if (co > ci) {
                let nights = Math.ceil((co - ci) / 86400000);
                nightsText.innerText = nights;
                totalText.innerText = 'Rp ' + (nights * price).toLocaleString();
                document.getElementById('nights').value = nights;
                document.getElementById('total_price').value = nights * price;
            }
        }

        /* =====================
           VALIDASI SUBMIT
           ===================== */
        document.querySelector('form').addEventListener('submit', function(e) {
            if (!room_id.value) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Kamar belum dipilih!',
                    text: 'Silakan pilih kamar terlebih dahulu.',
                });
            }
        });
    </script>
@endpush
