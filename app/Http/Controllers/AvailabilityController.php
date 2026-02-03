<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Location;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AvailabilityController extends Controller
{
    public function index()
    {
        $locations = Location::all();
        return view('availability.index', compact('locations'));
    }

    public function check(Request $request): JsonResponse
    {
        $request->validate([
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'location_id' => 'nullable|exists:locations,id'
        ]);

        $checkIn = $request->check_in;
        $checkOut = $request->check_out;

        // Cari kamar yang sudah dipesan dalam rentang tanggal tersebut
        $conflictedRoomIds = Reservation::where('status', '!=', 'cancelled')
            ->where(function ($q) use ($checkIn, $checkOut) {
                $q->where('check_in', '<', $checkOut)
                    ->where('check_out', '>', $checkIn);
            })
            ->pluck('room_id');

        // Ambil kamar yang TIDAK bentrok dan tersedia
        $rooms = Room::with('location')
            ->whereNotIn('id', $conflictedRoomIds)
            ->where('status', 'available')
            ->when($request->location_id, function ($q) use ($request) {
                return $q->where('location_id', $request->location_id);
            })
            ->get([
                'id',
                'name',
                'type',
                'capacity',
                'price_per_night',
                'location_id'
            ]);

        return response()->json($rooms);
    }
}
