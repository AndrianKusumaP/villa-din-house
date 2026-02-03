<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // =====================
        // LIST TAHUN DINAMIS
        // =====================
        $years = Reservation::select(DB::raw('YEAR(check_in) as year'))
            ->groupBy('year')
            ->orderBy('year', 'desc')
            ->pluck('year');

        // Default tahun
        $selectedYear = $request->year ?? now()->year;

        // =====================
        // BAR CHART (CHECKIN)
        // =====================
        $checkinPerMonth = Reservation::select(
            DB::raw('MONTH(check_in) as month'),
            DB::raw('COUNT(*) as total')
        )
            ->whereYear('check_in', $selectedYear)
            ->groupBy('month')
            ->pluck('total', 'month');

        $barData = [];
        for ($i = 1; $i <= 12; $i++) {
            $barData[] = $checkinPerMonth[$i] ?? 0;
        }

        // =====================
        // DONUT FILTER
        // =====================
        $selectedMonth = $request->month ?? now()->month;
        $selectedFinanceYear = $request->finance_year ?? now()->year;

        $income = Reservation::whereMonth('check_in', $selectedMonth)
            ->whereYear('check_in', $selectedFinanceYear)
            ->where('payment_status', 'paid')
            ->sum('total_price');

        $expense = Expense::whereMonth('date', $selectedMonth)
            ->whereYear('date', $selectedFinanceYear)
            ->sum('amount');

        $donutData = [(int)$income, (int)$expense];

        // =====================
        // CARDS
        // =====================
        $totalReservations = Reservation::count();
        $inHouse = Reservation::where('status', 'checked-in')->count();

        return view('dashboard', compact(
            'years',
            'selectedYear',
            'barData',
            'selectedMonth',
            'selectedFinanceYear',
            'donutData',
            'totalReservations',
            'inHouse',
            'income',
            'expense'
        ));
    }
}
