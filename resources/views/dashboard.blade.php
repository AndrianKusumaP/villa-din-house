@extends('layouts.app')
@section('title', 'Dashboard')

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/extensions/apexcharts/apexcharts.css') }}">
@endpush

@section('content')
    <div class="page-heading">
        <h3>Dashboard</h3>
    </div>

    <div class="page-content">

        {{-- ================= CARDS ================= --}}
        <div class="row">
            <div class="col-12 col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h6>Jumlah Reservasi</h6>
                        <h3>{{ $totalReservations }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h6>In House</h6>
                        <h3>{{ $inHouse }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h6>Pendapatan Bulan Ini</h6>
                        <h3>Rp {{ number_format($income, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h6>Pengeluaran Bulan Ini</h6>
                        <h3>Rp {{ number_format($expense, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- ================= BAR CHART ================= --}}
            <div class="col-12 col-lg-8">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">
                            Statistik Check In {{ $selectedYear }}
                        </h4>

                        <select class="form-select w-auto" onchange="location.href='?year='+this.value">
                            @foreach ($years as $y)
                                <option value="{{ $y }}" {{ $selectedYear == $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="card-body">
                        <div id="checkinBar"></div>
                    </div>
                </div>
            </div>

            {{-- ================= DONUT ================= --}}
            <div class="col-12 col-lg-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h4 class="card-title">Keuangan</h4>

                        <div class="d-flex gap-2 mt-2">
                            <select class="form-select" onchange="updateFinanceFilter()" id="financeMonth">
                                @for ($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ $selectedMonth == $m ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                    </option>
                                @endfor
                            </select>

                            <select class="form-select" onchange="updateFinanceFilter()" id="financeYear">
                                @foreach ($years as $y)
                                    <option value="{{ $y }}"
                                        {{ $selectedFinanceYear == $y ? 'selected' : '' }}>
                                        {{ $y }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="card-body d-flex justify-content-center align-items-center">
                        @if ($income == 0 && $expense == 0)
                            <div class="text-muted text-center">
                                Belum ada data keuangan
                            </div>
                        @else
                            <div id="financeDonut"></div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('js')
    <script src="{{ asset('assets/extensions/apexcharts/apexcharts.min.js') }}"></script>

    <script>
        function updateFinanceFilter() {
            let m = document.getElementById('financeMonth').value;
            let y = document.getElementById('financeYear').value;

            window.location.href = `?month=${m}&finance_year=${y}`;
        }

        var barOptions = {
            series: [{
                name: 'Check In',
                data: @json($barData)
            }],
            chart: {
                type: 'bar',
                height: 350,
                toolbar: {
                    show: false
                }
            },
            plotOptions: {
                bar: {
                    borderRadius: 6,
                    columnWidth: '45%'
                }
            },
            dataLabels: {
                enabled: false
            },
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des']
            },
            yaxis: {
                labels: {
                    formatter: function(val) {
                        return Math.round(val);
                    }
                },
                tickAmount: 4
            }
        };
        new ApexCharts(document.querySelector("#checkinBar"), barOptions).render();

        // DONUT
        @if (!($income == 0 && $expense == 0)) var donutOptions = {
                series: @json($donutData),
                labels: ['Pendapatan', 'Pengeluaran'],
                chart: {
                    type: 'donut',
                    height: 300
                },
                legend: {
                    position: 'bottom'
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '70%'
                        }
                    }
                }
            };
            new ApexCharts(document.querySelector("#financeDonut"), donutOptions).render(); @endif
    </script>
@endpush
