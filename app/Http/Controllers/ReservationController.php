<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReservationController extends Controller
{
    public function create(Request $request)
    {
        return view('reservations.index', [
            'rooms'        => Room::where('status', 'available')->get(),
            'selectedRoom' => $request->room_id ?? null,
            'checkIn'     => $request->check_in ?? null,
            'checkOut'    => $request->check_out ?? null,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'guest_name' => 'required|string',
            'email' => 'required|email',
            'birth_date' => 'required|date',
            'gender' => 'required',
            'address' => 'required',
            'city' => 'required',
            'country' => 'required',
            'document_type' => 'required',
            'document_number' => 'required',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
            'payment_status' => 'required',
        ]);

        $checkIn  = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        $nights   = $checkIn->diffInDays($checkOut);

        if ($nights <= 0) {
            return back()->withInput()
                ->with('swal_error', 'Tanggal tidak valid.');
        }

        // ambil harga kamar
        $room = Room::findOrFail($request->room_id);
        $total = $nights * $room->price_per_night;

        // ===== CEK BENTROK =====
        $overlap = Reservation::where('room_id', $request->room_id)
            ->whereIn('status', ['pending', 'confirmed', 'checked-in'])
            ->where(function ($q) use ($checkIn, $checkOut) {

                $q->where(function ($q2) use ($checkIn, $checkOut) {
                    $q2->where('check_in', '<', $checkOut)
                        ->where('check_out', '>', $checkIn);
                });
            })->exists();
        if ($overlap) {
            return back()->withInput()
                ->with('error', 'Kamar sudah dipesan pada tanggal tersebut.');
        }

        // ===== SIMPAN =====
        Reservation::create([
            'room_id' => $request->room_id,
            'guest_name' => $request->guest_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'city' => $request->city,
            'country' => $request->country,
            'birth_date' => $request->birth_date,
            'gender' => $request->gender,
            'document_type' => $request->document_type,
            'document_number' => $request->document_number,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'guests' => $request->guests,
            'nights' => $nights,
            'status' => 'confirmed',
            'payment_status' => $request->payment_status,
            'total_price' => $total,
            'special_requests' => $request->special_requests,
            'booking_date' => now(),
        ]);

        return redirect('/reservations')
            ->with('success', 'Reservasi berhasil disimpan!');
    }

    public function index(Request $request)
    {
        $query = Reservation::with('room.location');

        if ($request->location) {
            $query->whereHas('room', function ($q) use ($request) {
                $q->where('location_id', $request->location);
            });
        }

        if ($request->check_in) {
            $query->whereDate('check_in', $request->check_in);
        }

        return view('data-reservations.index', [
            'reservations' => $query->latest()->get(),
            'locations'    => Location::all()
        ]);
    }

    public function update(Request $request, $id)
    {
        $r = Reservation::findOrFail($id);
        $r->update($request->all());

        return back()->with('success', 'Reservasi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Reservation::findOrFail($id)->delete();
        return back()->with('success', 'Reservasi berhasil dihapus!');
    }

    public function filter(Request $request)
    {
        $query = Reservation::with('room.location');

        if ($request->location) {
            $query->whereHas('room', function ($q) use ($request) {
                $q->where('location_id', $request->location);
            });
        }

        if ($request->check_in) {
            $query->whereDate('check_in', $request->check_in);
        }

        return response()->json($query->latest()->get());
    }
}
