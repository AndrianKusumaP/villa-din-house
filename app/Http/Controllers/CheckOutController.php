<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Reservation;
use Illuminate\Http\Request;

class CheckOutController extends Controller
{
    public function index()
    {
        return view('check-out.index', [
            'reservations' => Reservation::where('status', 'checked-in')->get(),
            'locations' => Location::all()
        ]);
    }

    public function store(Request $r, $id)
    {
        Reservation::findOrFail($id)->update([
            'check_out_time' => $r->check_out_time,
            'status' => 'checked-out'
        ]);
        return back()->with('success', 'Berhasil check out');
    }

    public function filter(Request $r)
    {
        $q = Reservation::with('room.location')->where('status', 'checked-in');

        if ($r->location) {
            $q->whereHas('room.location', fn($s) => $s->where('id', $r->location));
        }

        if ($r->check_out) {
            $q->whereDate('check_out', $r->check_out);
        }

        return response()->json($q->get());
    }
}
