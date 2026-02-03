@extends('layouts.app')
@section('title', 'Laporan Keuangan')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <h3>Laporan Keuangan</h3>
            <p class="text-subtitle text-muted">Ringkasan pendapatan dan pengeluaran villa</p>
        </div>

        {{-- FILTER --}}
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" id="filterForm" class="row g-3">
                    <div class="col-md-3">
                        <label>Dari Tanggal</label>
                        <input type="date" name="start_date" id="startDate" class="form-control"
                            value="{{ $startDate }}" required>
                    </div>
                    <div class="col-md-3">
                        <label>Sampai Tanggal</label>
                        <input type="date" name="end_date" id="endDate" class="form-control"
                            value="{{ $endDate }}" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-filter"></i> Filter
                        </button>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" id="exportPdf" class="btn btn-danger w-100">
                            <i class="bi bi-file-pdf"></i> Export PDF
                        </button>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" id="thisMonth" class="btn btn-outline-secondary w-100">
                            Bulan Ini
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- SUMMARY CARDS --}}
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Total Pendapatan</h6>
                                <h4 class="mb-0 text-white">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h4>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-currency-dollar fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Total Pengeluaran</h6>
                                <h4 class="mb-0 text-white">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</h4>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-cash-coin fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Laba Bersih</h6>
                                <h4 class="mb-0 text-white">Rp {{ number_format($totalIncome - $totalExpenses, 0, ',', '.') }}</h4>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-graph-up fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Jumlah Reservasi</h6>
                                <h4 class="mb-0 text-white">{{ $totalReservations }}</h4>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-calendar-check fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- DETAIL RESERVASI --}}
        <section class="section mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="bi bi-calendar-plus"></i> Detail Reservasi
                        <span class="badge bg-primary">{{ $reservations->count() }} transaksi</span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="reservationTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal Check In</th>
                                    <th>Nama Tamu</th>
                                    <th>Kamar</th>
                                    <th>Durasi</th>
                                    <th>Status</th>
                                    <th>Pembayaran</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reservations as $i => $r)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $r->check_in }}</td>
                                        <td>{{ $r->guest_name }}</td>
                                        <td>{{ $r->room->name }}</td>
                                        <td>{{ $r->nights }} malam</td>
                                        <td>
                                            <span
                                                class="badge bg-{{ $r->status == 'confirmed' ? 'warning' : ($r->status == 'checked-in' ? 'success' : ($r->status == 'checked-out' ? 'secondary' : 'danger')) }}">
                                                {{ $r->status }}
                                            </span>
                                        </td>
                                        <td>
                                            <span
                                                class="badge bg-{{ $r->payment_status == 'paid' ? 'success' : 'danger' }}">
                                                {{ $r->payment_status }}
                                            </span>
                                        </td>
                                        <td class="text-end">Rp {{ number_format($r->total_price, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-primary">
                                    <th colspan="7" class="text-end">TOTAL PENDAPATAN:</th>
                                    <th class="text-end">Rp {{ number_format($totalIncome, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        {{-- DETAIL PENGELUARAN --}}
        <section class="section mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="bi bi-cash-coin"></i> Detail Pengeluaran
                        <span class="badge bg-danger">{{ $expenses->count() }} transaksi</span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="expenseTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Kategori</th>
                                    <th>Keterangan</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($expenses as $i => $e)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $e->date }}</td>
                                        <td>{{ $e->category->name ?? '-' }}</td>
                                        <td>{{ $e->description }}</td>
                                        <td class="text-end">Rp {{ number_format($e->amount, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-danger">
                                    <th colspan="4" class="text-end">TOTAL PENGELUARAN:</th>
                                    <th class="text-end">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        {{-- STATISTIK KAMAR --}}
        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="bi bi-house-door"></i> Statistik Per Kamar
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach ($rooms as $room)
                            @php
                                $roomIncome = $room->reservations->sum('total_price');
                                $roomBookings = $room->reservations->count();
                            @endphp
                            @if ($roomBookings > 0)
                                <div class="col-md-4 mb-3">
                                    <div class="card border">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <h6 class="card-title">{{ $room->name }}</h6>
                                                    <p class="text-muted mb-1">
                                                        <small>Tipe: {{ $room->type }}</small>
                                                    </p>
                                                    <p class="mb-1">
                                                        <i class="bi bi-calendar-check"></i>
                                                        {{ $roomBookings }} booking
                                                    </p>
                                                </div>
                                                <div class="text-end">
                                                    <h6 class="text-success">
                                                        Rp {{ number_format($roomIncome, 0, ',', '.') }}
                                                    </h6>
                                                    <span
                                                        class="badge bg-{{ $room->status == 'available' ? 'success' : ($room->status == 'occupied' ? 'warning' : 'secondary') }}">
                                                        {{ $room->status }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            // DataTable untuk tabel reservasi
            $('#reservationTable').DataTable({
                pageLength: 10,
                order: [
                    [1, 'desc']
                ]
            });

            // DataTable untuk tabel pengeluaran
            $('#expenseTable').DataTable({
                pageLength: 10,
                order: [
                    [1, 'desc']
                ]
            });

            // Filter untuk bulan ini
            $('#thisMonth').on('click', function() {
                let now = new Date();
                let firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
                let lastDay = new Date(now.getFullYear(), now.getMonth() + 1, 0);

                $('#startDate').val(firstDay.toISOString().split('T')[0]);
                $('#endDate').val(lastDay.toISOString().split('T')[0]);
                $('#filterForm').submit();
            });

            // Export PDF
            $('#exportPdf').on('click', function() {
                let startDate = $('#startDate').val();
                let endDate = $('#endDate').val();

                if (!startDate || !endDate) {
                    Swal.fire('Peringatan', 'Harap pilih tanggal terlebih dahulu', 'warning');
                    return;
                }

                let url = "{{ route('report.export') }}";
                url += '?start_date=' + startDate + '&end_date=' + endDate + '&type=pdf';

                window.open(url, '_blank');
            });

            // Validasi tanggal
            $('#filterForm').on('submit', function(e) {
                let start = new Date($('#startDate').val());
                let end = new Date($('#endDate').val());

                if (start > end) {
                    e.preventDefault();
                    Swal.fire('Error', 'Tanggal mulai tidak boleh lebih besar dari tanggal akhir', 'error');
                    return false;
                }
            });
        });
    </script>
@endpush

@push('css')
    <style>
        .card {
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .card.bg-primary,
        .card.bg-danger,
        .card.bg-success,
        .card.bg-info {
            border: none;
        }

        .table th {
            background-color: #f8f9fa;
        }

        .badge {
            font-size: 0.75em;
            padding: 0.4em 0.8em;
        }
    </style>
@endpush
