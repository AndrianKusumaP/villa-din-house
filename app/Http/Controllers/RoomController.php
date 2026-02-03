<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Location;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('location')->get();
        $locations = Location::all();
        return view('rooms.index', compact('rooms', 'locations'));
    }

    public function store(Request $request)
    {
        Room::create($request->all());
        return back()->with('success', 'Data kamar berhasil disimpan!');
    }

    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);
        $room->update($request->all());
        return back()->with('success', 'Data kamar berhasil diupdate!');
    }

    public function destroy($id)
    {
        Room::findOrFail($id)->delete();
        return back()->with('success', 'Data kamar berhasil dihapus!');
    }
}
