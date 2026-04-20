<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
class AdminRoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::with('occupancy');

        if ($request->filled('status')) {
            $query->where('Status', $request->status);
        }

        if ($request->filled('floor')) {
            $query->where('Floor', $request->floor);
        }

        if ($request->filled('search')) {
            $query->where('RoomNumber', 'like', '%' . $request->search . '%');
        }

        $rooms = $query->get();

        $floors = Room::select('Floor')->distinct()->orderBy('Floor')->pluck('Floor');

        return view('admin.rooms.index', compact('rooms', 'floors'));
    }   


    public function create()
    {
        return view('admin.rooms.add-room');
    }

    public function store(Request $request)
    {
        $request->validate([
            'RoomNumber' => 'required|unique:room,RoomNumber',
            'Capacity' => 'required|integer|min:1',
            'Floor' => 'required|integer'
        ]);

        Room::create([
            'RoomNumber' => $request->RoomNumber,
            'Capacity' => $request->Capacity,
            'Floor' =>$request->Floor
        ]);

        return redirect('/admin/rooms')
               ->with('success', 'Room added successfully');
    }

    public function edit($id)
    {
        //if found then fetch object otherwise 404
        $room = Room::findOrFail($id);
        {
            return view('admin.rooms.edit-room', compact('room'));//compact means send room data to blade file
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
                                    //unique:TABLE,COLUMN,IGNORE_VALUE,IGNORE_COLUMN
            'RoomNumber' =>'required|unique:room,RoomNumber,' . $id . ',RoomID',
            'Capacity' =>'required|integer|min:1',
            'Floor' => 'required|integer',
            'Status' => 'required'
        ]);
        //fetch data
        $room = Room::findorFail($id);

        $room->update([
            'RoomNumber'=> $request->RoomNumber,
            'Capacity' => $request->Capacity,
            'Floor' => $request->Floor,
            'Status' => $request->Status
        ]);

        return redirect('/admin/rooms')
            ->with('success', 'Room updated successfully');
    }
}
