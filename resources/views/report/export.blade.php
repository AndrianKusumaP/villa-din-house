<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan Villa Din House</title>
    <style>
        @page {
            margin: 50px 40px;
        }

        body {
            font-family: 'DejaVu Sans', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            font-size: 12px;
            color: #333;
            line-height: 1.4;
        }

        /* Header */
        .header {
            border-bottom: 2px solid #4e73df;
            padding-bottom: 15px;
            margin-bottom: 25px;
            position: relative;
        }

        .header::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, #4e73df 0%, #1cc88a 100%);
        }

        .company-name {
            font-size: 24px;
            font-weight: 700;
            color: #4e73df;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }

        .report-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .period-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
            padding: 10px 15px;
            background-color: #f8f9fe;
            border-radius: 8px;
            border-left: 4px solid #4e73df;
        }

        .period-text {
            font-size: 14px;
            font-weight: 600;
            color: #4e73df;
        }

        .period-dates {
            font-size: 13px;
            color: #666;
        }

        /* Summary Cards */
        .summary-container {
            display: flex;
            justify-content: space-between;
            margin: 25px 0 30px;
            gap: 15px;
        }

        .summary-card {
            flex: 1;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            text-align: center;
            min-height: 120px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .summary-card.income {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            border: 1px solid #4e73df;
        }

        .summary-card.expense {
            background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%);
            border: 1px solid #e74a3b;
        }

        .summary-card.profit {
            background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
            border: 1px solid #1cc88a;
        }

        .summary-card.count {
            background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
            border: 1px solid #36b9cc;
        }

        .summary-card h3 {
            font-size: 22px;
            font-weight: 700;
            color: white;
            margin: 0 0 5px 0;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        .summary-card p {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.9);
            margin: 0;
            font-weight: 500;
        }

        /* Tables */
        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #2e3a59;
            margin: 25px 0 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e3e6f0;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
            color: #4e73df;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            page-break-inside: avoid;
        }

        table th {
            background: linear-gradient(to bottom, #f8f9fe 0%, #e3e6f0 100%);
            color: #4e73df;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px 10px;
            border: 1px solid #dddfeb;
            text-align: left;
            vertical-align: middle;
        }

        table td {
            padding: 10px;
            border: 1px solid #dddfeb;
            font-size: 11px;
            vertical-align: middle;
        }

        table tbody tr:nth-child(even) {
            background-color: #fdfdfe;
        }

        table tbody tr:hover {
            background-color: #f8f9fe;
        }

        .text-end {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .text-bold {
            font-weight: 700;
        }

        /* Status Badges */
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .badge.confirmed {
            background-color: #f6c23e;
            color: #fff;
        }

        .badge.checked-in {
            background-color: #1cc88a;
            color: #fff;
        }

        .badge.checked-out {
            background-color: #6e707e;
            color: #fff;
        }

        .badge.cancelled {
            background-color: #e74a3b;
            color: #fff;
        }

        .badge.paid {
            background-color: #1cc88a;
            color: #fff;
        }

        .badge.unpaid {
            background-color: #e74a3b;
            color: #fff;
        }

        /* Table Footer */
        table tfoot tr {
            background: linear-gradient(to bottom, #f8f9fe 0%, #e3e6f0 100%);
            font-weight: 700;
        }

        table tfoot td {
            font-size: 12px;
            color: #4e73df;
            border-top: 2px solid #4e73df;
        }

        /* Footer */
        .footer {
            margin-top: 50px;
            padding-top: 15px;
            border-top: 1px solid #e3e6f0;
            font-size: 10px;
            color: #6e707e;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .print-info {
            font-style: italic;
        }

        .page-number {
            font-weight: 600;
        }

        /* Page Break */
        .page-break {
            page-break-after: always;
        }

        /* Utility Classes */
        .mb-20 {
            margin-bottom: 20px;
        }

        .mt-20 {
            margin-top: 20px;
        }

        .border-radius {
            border-radius: 8px;
        }

        .shadow-sm {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        /* Summary Grid */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin: 25px 0 30px;
        }

        @media print {
            body {
                font-size: 11px;
            }

            .summary-grid {
                gap: 10px;
            }

            .summary-card {
                padding: 12px;
            }

            .summary-card h3 {
                font-size: 20px;
            }

            table th,
            table td {
                padding: 8px 6px;
                font-size: 10px;
            }
        }
    </style>
</head>

<body>
    <!-- Header Section -->
    <div class="header">
        <div class="company-name">VILLA DIN HOUSE</div>
        <div class="report-title">LAPORAN KEUANGAN</div>

        <div class="period-info">
            <div class="period-text">PERIODE LAPORAN</div>
            <div class="period-dates">
                <strong>{{ date('d F Y', strtotime($start_date)) }}</strong>
                s/d
                <strong>{{ date('d F Y', strtotime($end_date)) }}</strong>
            </div>
        </div>
    </div>

    <!-- Reservations Section -->
    <div class="section-title">
        DETAIL RESERVASI ({{ $reservations->count() }} Transaksi)
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">NO</th>
                <th style="width: 12%;">TANGGAL</th>
                <th style="width: 22%;">NAMA TAMU</th>
                <th style="width: 15%;">KAMAR</th>
                <th style="width: 8%;" class="text-center">DURASI</th>
                <th style="width: 12%;" class="text-center">STATUS</th>
                <th style="width: 12%;" class="text-center">PEMBAYARAN</th>
                <th style="width: 14%;" class="text-end">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reservations as $i => $r)
                <tr>
                    <td class="text-center text-bold">{{ $i + 1 }}</td>
                    <td>{{ date('d/m/Y', strtotime($r->check_in)) }}</td>
                    <td class="text-bold">{{ $r->guest_name }}</td>
                    <td>{{ $r->room->name ?? '-' }}</td>
                    <td class="text-center">{{ $r->nights }} malam</td>
                    <td class="text-center">
                        <span class="badge {{ $r->status }}">
                            {{ $r->status }}
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="badge {{ $r->payment_status }}">
                            {{ $r->payment_status }}
                        </span>
                    </td>
                    <td class="text-end text-bold">Rp {{ number_format($r->total_price, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px;">
                        Tidak ada data reservasi pada periode ini
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7" class="text-end text-bold">TOTAL PENDAPATAN:</td>
                <td class="text-end text-bold" style="color: #1cc88a; font-size: 12px;">
                    Rp {{ number_format($total_income, 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

    <!-- Page Break for Expenses -->
    <div class="page-break"></div>

    <!-- Expenses Section -->
    <div class="section-title">
        DETAIL PENGELUARAN ({{ $expenses->count() }} Transaksi)
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">NO</th>
                <th style="width: 12%;">TANGGAL</th>
                <th style="width: 20%;">KATEGORI</th>
                <th style="width: 38%;">KETERANGAN</th>
                <th style="width: 25%;" class="text-end">JUMLAH</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($expenses as $i => $e)
                <tr>
                    <td class="text-center text-bold">{{ $i + 1 }}</td>
                    <td>{{ date('d/m/Y', strtotime($e->date)) }}</td>
                    <td class="text-bold">{{ $e->category->name ?? '-' }}</td>
                    <td>{{ $e->description ?: '-' }}</td>
                    <td class="text-end text-bold">Rp {{ number_format($e->amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="padding: 20px;">
                        Tidak ada data pengeluaran pada periode ini
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-end text-bold">TOTAL PENGELUARAN:</td>
                <td class="text-end text-bold" style="color: #e74a3b; font-size: 12px;">
                    Rp {{ number_format($total_expenses, 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

    <!-- Summary Section -->
    <div class="mt-20"
        style="background: #f8f9fe; padding: 20px; border-radius: 10px; border-left: 5px solid #4e73df;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <div style="font-size: 14px; color: #4e73df; font-weight: 700; margin-bottom: 5px;">
                    RINGKASAN KINERJA KEUANGAN
                </div>
                <div style="font-size: 11px; color: #6e707e;">
                    Periode {{ date('d F Y', strtotime($start_date)) }} - {{ date('d F Y', strtotime($end_date)) }}
                </div>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 16px; font-weight: 700; color: {{ $net_profit >= 0 ? '#1cc88a' : '#e74a3b' }};">
                    Rp {{ number_format($net_profit, 0, ',', '.') }}
                </div>
                <div style="font-size: 11px; color: #6e707e;">
                    Laba {{ $net_profit >= 0 ? 'Bersih' : 'Rugi' }}
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-top: 15px;">
            <div style="text-align: center;">
                <div style="font-size: 13px; font-weight: 600; color: #4e73df;">{{ $reservations->count() }}</div>
                <div style="font-size: 10px; color: #6e707e;">Total Reservasi</div>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 13px; font-weight: 600; color: #1cc88a;">Rp
                    {{ number_format($total_income / max($reservations->count(), 1), 0, ',', '.') }}</div>
                <div style="font-size: 10px; color: #6e707e;">Rata-rata per Reservasi</div>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 13px; font-weight: 600; color: #36b9cc;">
                    {{ $total_income > 0 ? round(($net_profit / $total_income) * 100, 1) : 0 }}%
                </div>
                <div style="font-size: 10px; color: #6e707e;">Margin Laba</div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="print-info">
            Dicetak pada: {{ date('d F Y H:i:s') }} • Villa Din House Management System
        </div>
    </div>

    <script>
        // Script untuk nomor halaman
        document.addEventListener("DOMContentLoaded", function() {
            var totalPages = Math.ceil(window.performance.getEntriesByType("navigation")[0].loadEventEnd / 1000);
            var pageNumber = 1;

            // Set page numbers
            document.querySelectorAll('.page').forEach(function(el) {
                el.textContent = pageNumber++;
            });

            // Add page break if content is long
            var bodyHeight = document.body.scrollHeight;
            var pageHeight = window.innerHeight;

            if (bodyHeight > pageHeight * 0.8) {
                var tables = document.querySelectorAll('table');
                if (tables.length > 0) {
                    var lastTable = tables[tables.length - 1];
                    if (lastTable.offsetTop + lastTable.offsetHeight > pageHeight * 0.7) {
                        lastTable.classList.add('page-break-before');
                    }
                }
            }
        });
    </script>
</body>

</html>
