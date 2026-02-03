<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Reservation;
use Illuminate\Http\Request;

class CheckInController extends Controller
{
    public function index()
    {
        return view('check-in.index', [
            'reservations' => Reservation::where('status', 'confirmed')->get(),
            'locations' => Location::all()
        ]);
    }

    public function store(Request $r, $id)
    {
        $res = Reservation::findOrFail($id);
        $res->update([
            'check_in_time' => $r->check_in_time,
            'status' => 'checked-in'
        ]);

        return back()->with('success', 'Tamu berhasil check in!');
    }

    public function filter(Request $r)
    {
        $q = Reservation::with(['room.location'])
            ->where('status', 'confirmed');

        if ($r->location) {
            $q->whereHas('room.location', function ($s) use ($r) {
                $s->where('id', $r->location);
            });
        }

        if ($r->check_in) {
            $q->whereDate('check_in', $r->check_in);
        }

        return response()->json($q->get());
    }
}
