<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Reservation;
use Illuminate\Http\Request;

class InHouseController extends Controller
{
    public function index()
    {
        return view('in-house.index', [
            'reservations' => Reservation::where('status', 'checked-in')->get(),
            'locations' => Location::all()
        ]);
    }

    public function filter(Request $request)
    {
        $query = Reservation::with('room.location')->where('status', 'checked-in');

        if ($request->location) {
            $query->whereHas('room.location', function ($q) use ($request) {
                $q->where('id', $request->location);
            });
        }

        return response()->json($query->get());
    }
}
