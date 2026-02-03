<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Expense;
use App\Models\Room;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function financial()
    {
        $startDate = request('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = request('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Pendapatan dari reservasi
        $reservations = Reservation::whereBetween('check_in', [$startDate, $endDate])
            ->where('status', '!=', 'cancelled')
            ->with('room')
            ->get();

        $totalIncome = $reservations->sum('total_price');
        $totalReservations = $reservations->count();

        // Pengeluaran
        $expenses = Expense::with('category')
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        $totalExpenses = $expenses->sum('amount');

        // Statistik per kamar
        $rooms = Room::with(['reservations' => function($q) use ($startDate, $endDate) {
            $q->whereBetween('check_in', [$startDate, $endDate])
              ->where('status', '!=', 'cancelled');
        }])->get();

        // Statistik per lokasi
        $locations = \App\Models\Location::with(['rooms.reservations' => function($q) use ($startDate, $endDate) {
            $q->whereBetween('check_in', [$startDate, $endDate])
              ->where('status', '!=', 'cancelled');
        }])->get();

        return view('report.financial', compact(
            'startDate',
            'endDate',
            'reservations',
            'expenses',
            'totalIncome',
            'totalExpenses',
            'totalReservations',
            'rooms',
            'locations'
        ));
    }

    public function export(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        // Data untuk export
        $reservations = Reservation::whereBetween('check_in', [$startDate, $endDate])
            ->where('status', '!=', 'cancelled')
            ->with('room')
            ->get();

        $expenses = Expense::with('category')
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        $data = [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'reservations' => $reservations,
            'expenses' => $expenses,
            'total_income' => $reservations->sum('total_price'),
            'total_expenses' => $expenses->sum('amount'),
            'net_profit' => $reservations->sum('total_price') - $expenses->sum('amount')
        ];

        if ($request->type == 'pdf') {
            $pdf = Pdf::loadView('report.export', $data);
            return $pdf->download('laporan-keuangan-'.date('Y-m-d').'.pdf');
        }

        return view('report.export', $data);
    }
}
