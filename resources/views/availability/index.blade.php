@extends('layouts.app')

@section('title', 'Cek Ketersediaan Kamar')

@push('css')
    <style>
        .room-card {
            transition: all 0.25s ease;
            border-radius: 14px;
        }

        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.12);
        }
    </style>
@endpush

@section('content')
    <div class="page-heading">
        <h3>Cek Ketersediaan Kamar</h3>
        <p class="text-muted">Periksa ketersediaan kamar berdasarkan tanggal dan lokasi</p>
    </div>

    <div class="page-content">
        <div class="row g-4">

            {{-- FORM --}}
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Tanggal Check In</label>
                                <input type="date" class="form-control" id="checkInDate">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tanggal Check Out</label>
                                <input type="date" class="form-control" id="checkOutDate">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Lokasi</label>
                                <select class="form-select" id="location_id">
                                    <option value="">-- Pilih Lokasi --</option>
                                    @foreach ($locations as $l)
                                        <option value="{{ $l->id }}">{{ $l->location_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- DURASI --}}
                            <div class="col-12">
                                <div class="alert border align-items-center d-flex gap-2 mb-0">
                                    <i class="fa-regular fa-clock text-primary"></i>
                                    Durasi menginap:
                                    <strong id="nightText">0 malam</strong>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <button class="btn btn-primary w-100" id="checkButton">
                                    <i class="fa-solid fa-magnifying-glass"></i> Cek Ketersediaan
                                </button>
                            </div>

                            <div class="col-md-6">
                                <button class="btn btn-outline-secondary w-100" id="resetButton">
                                    <i class="fa-solid fa-rotate-right"></i> Reset
                                </button>
                            </div>

                        </div>

                    </div>
                </div>
            </div>

            {{-- INFO --}}
            <div class="col-lg-4">
                <div class="card border-start border-4 border-primary mb-3 shadow-sm">
                    <div class="card-body align-items-center d-flex gap-3">
                        <i class="fa fa-info-circle fs-3 text-primary"></i>
                        <div>
                            <h6 class="mb-1">Informasi</h6>
                            <p class="mb-0 small text-muted">
                                Masukkan tanggal check-in, check-out, dan pilih lokasi.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="card border-start border-4 border-primary shadow-sm">
                    <div class="card-body align-items-center d-flex gap-3">
                        <i class="fa fa-clock fs-3 text-primary"></i>
                        <div>
                            <h6 class="mb-1">Waktu Check In/Out</h6>
                            <p class="mb-0 small text-muted">
                                Check In: <b>14:00 WITA</b><br>
                                Check Out: <b>12:00 WITA</b>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- MODAL --}}
    <div class="modal fade" id="roomModal">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Kamar Tersedia</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-4" id="roomResult"></div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        // Buat fungsi selectRoom di scope global
        function selectRoom(roomId, checkIn, checkOut) {
            console.log('Memilih kamar:', {
                roomId,
                checkIn,
                checkOut
            });

            // Bangun URL dengan query parameters
            const params = new URLSearchParams({
                room_id: roomId,
                check_in: checkIn,
                check_out: checkOut
            });

            const url = "{{ route('reservations.create') }}?" + params.toString();
            console.log('Redirect ke:', url);

            // Redirect
            window.location.href = url;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const checkIn = document.getElementById('checkInDate');
            const checkOut = document.getElementById('checkOutDate');
            const nightText = document.getElementById('nightText');
            const checkButton = document.getElementById('checkButton');
            const resetButton = document.getElementById('resetButton');
            const roomModal = document.getElementById('roomModal');

            // Variabel untuk menyimpan state tombol
            let isButtonLoading = false;
            let originalButtonState = null;

            // Fungsi hitung malam
            function hitungMalam() {
                if (checkIn.value && checkOut.value) {
                    let d = (new Date(checkOut.value) - new Date(checkIn.value)) / (1000 * 60 * 60 * 24);
                    nightText.innerText = d > 0 ? d + ' malam' : '0 malam';
                }
            }

            // Fungsi untuk set loading state
            function setLoadingState(isLoading) {
                if (isLoading) {
                    // Simpan state asli
                    originalButtonState = {
                        html: checkButton.innerHTML,
                        disabled: checkButton.disabled
                    };

                    // Set loading state
                    checkButton.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Memuat...';
                    checkButton.disabled = true;
                    isButtonLoading = true;
                } else {
                    // Kembalikan ke state semula
                    if (originalButtonState) {
                        checkButton.innerHTML = originalButtonState.html;
                        checkButton.disabled = originalButtonState.disabled;
                    } else {
                        checkButton.innerHTML = '<i class="fa-solid fa-magnifying-glass"></i> Cek Ketersediaan';
                        checkButton.disabled = false;
                    }
                    isButtonLoading = false;
                }
            }

            // Event listeners untuk tanggal
            checkIn.addEventListener('change', function() {
                hitungMalam();

                if (this.value) {
                    // set minimum checkout = checkin
                    checkOut.min = this.value;

                    // reset checkout jika lebih kecil
                    if (checkOut.value && checkOut.value < this.value) {
                        checkOut.value = '';
                        nightText.innerText = '0 malam';
                    }
                }
            });
            checkOut.addEventListener('change', hitungMalam);


            // Event listener untuk modal close (backup)
            if (roomModal) {
                roomModal.addEventListener('hidden.bs.modal', function() {
                    // Pastikan tombol direset saat modal ditutup
                    setLoadingState(false);
                });
            }

            // Fungsi load rooms
            async function loadRooms() {
                const checkInVal = document.getElementById('checkInDate').value;
                const checkOutVal = document.getElementById('checkOutDate').value;
                const location = document.getElementById('location_id').value;

                if (!checkInVal || !checkOutVal) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tanggal belum lengkap',
                        text: 'Silakan isi tanggal check-in dan check-out terlebih dahulu.',
                    });
                    return;
                }

                if (new Date(checkInVal) >= new Date(checkOutVal)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Tanggal tidak valid',
                        text: 'Tanggal check-out harus setelah tanggal check-in.',
                    });
                    return;
                }

                try {
                    // Set loading state
                    setLoadingState(true);

                    const response = await fetch("{{ route('availability.check') }}", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                            "Content-Type": "application/json",
                            "Accept": "application/json"
                        },
                        body: JSON.stringify({
                            check_in: checkInVal,
                            check_out: checkOutVal,
                            location_id: location || null
                        })
                    });

                    // Parse response
                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message || data.error || 'Terjadi kesalahan server');
                    }

                    // Tampilkan hasil
                    let html = "";
                    if (!data || data.length === 0) {
                        html = `<div class="col-12 text-center text-muted py-4">
                        <i class="fa fa-bed fa-3x mb-3"></i>
                        <h5>Tidak ada kamar tersedia</h5>
                        <p class="small">Tidak ada kamar yang tersedia untuk periode tanggal yang dipilih</p>
                    </div>`;
                    } else {
                        data.forEach(r => {
                            const price = r.price_per_night ?
                                new Intl.NumberFormat('id-ID').format(r.price_per_night) :
                                '0';

                            html += `
                            <div class="col-md-4">
                                <div class="card room-card shadow-sm h-100 border-0">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h5 class="mb-0">${r.name || 'N/A'}</h5>
                                            <span class="badge bg-light-primary text-primary">
                                                ${r.type || 'Standard'}
                                            </span>
                                        </div>
                                        <div class="mb-2 text-muted small">
                                            <i class="fa fa-users me-1"></i>
                                            Kapasitas: <b>${r.capacity || 0}</b> orang
                                        </div>
                                        <div class="price-box my-2">
                                            <span class="text-muted small">Harga / malam</span>
                                            <h4 class="fw-bold text-primary mb-0">Rp ${price}</h4>
                                        </div>
                                        <div class="mt-auto">
                                            <button class="btn btn-primary w-100 btn-sm"
                                                    onclick="window.selectRoom(${r.id}, '${checkInVal}', '${checkOutVal}')">
                                                <i class="fa fa-check me-1"></i> Pilih Kamar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>`;
                        });
                    }

                    document.getElementById('roomResult').innerHTML = html;

                    // Reset tombol SEBELUM modal muncul
                    setLoadingState(false);

                    // Tampilkan modal
                    const modal = new bootstrap.Modal(document.getElementById('roomModal'));
                    modal.show();

                } catch (error) {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan: ' + error.message);

                    // Reset tombol jika error
                    setLoadingState(false);
                }
            }

            // Fungsi reset form
            function resetForm() {
                document.getElementById('checkInDate').value = '';
                document.getElementById('checkOutDate').value = '';
                document.getElementById('location_id').value = '';
                nightText.innerText = '0 malam';
            }

            // Event listeners untuk tombol
            checkButton.addEventListener('click', loadRooms);
            resetButton.addEventListener('click', resetForm);
        });
    </script>
@endpush
