<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Reservation;
use Illuminate\Http\Request;
use App\Models\ReservationExtend;
use App\Models\Location;

class ReservationExtendController extends Controller
{
    public function index()
    {
        $locations = Location::all();

        $reservations = Reservation::with(['room', 'room.location'])
            ->where('status', 'checked-in')
            ->get();

        return view('extend.index', compact('reservations', 'locations'));
    }

    public function filter(Request $request)
    {
        $query = Reservation::with(['room', 'room.location'])
            ->where('status', 'checked-in');

        if ($request->location) {
            $query->whereHas('room.location', function ($q) use ($request) {
                $q->where('id', $request->location);
            });
        }

        if ($request->check_out) {
            $query->whereDate('check_out', $request->check_out);
        }

        $reservations = $query->get();

        return response()->json($reservations);
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'new_check_out' => 'required|date|after:today'
        ]);

        $reservation = Reservation::with('room')->findOrFail($id);

        $old = Carbon::parse($reservation->check_out);
        $new = Carbon::parse($request->new_check_out);

        $extraNights = $old->diffInDays($new);
        $extraPrice  = $extraNights * $reservation->room->price_per_night;

        $overlap = Reservation::where('room_id', $reservation->room_id)
            ->where('id', '!=', $reservation->id)
            ->whereIn('status', ['pending', 'confirmed', 'checked-in'])
            ->where(function ($q) use ($old, $new) {
                $q->where('check_in', '<', $new)
                    ->where('check_out', '>', $old);
            })
            ->exists();

        if ($overlap) {
            return back()->with('error', 'Extend gagal! Tanggal tersebut sudah ada reservasi lain untuk kamar ini.');
        }

        DB::transaction(function () use ($reservation, $old, $new, $extraNights, $extraPrice) {
            // Simpan data extend ke tabel reservation_extends
            ReservationExtend::create([
                'reservation_id' => $reservation->id,
                'old_check_out'  => $old->toDateString(),
                'new_check_out'  => $new->toDateString(),
                'extra_nights'   => $extraNights,
                'extra_price'    => $extraPrice
            ]);

            // Update reservation
            $reservation->update([
                'check_out'   => $new->toDateString(),
                'nights'      => $reservation->nights + $extraNights,
                'total_price' => $reservation->total_price + $extraPrice
            ]);
        });

        return back()->with('success', 'Extend stay berhasil. Tambahan ' . $extraNights . ' malam dengan biaya Rp ' . number_format($extraPrice, 0, ',', '.'));
    }
}
