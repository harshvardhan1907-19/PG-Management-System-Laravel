<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoomAllocation;
use App\Models\PGMember;
use App\Models\Room;
use App\Models\RoomOccupancy;

class AdminRoomAllocationController extends Controller
{
    // List All Allotments
    //private Functions
    private function releaseRoom($allocation)
    {
        if ($allocation->Status === 'Inactive') {
            return;
        }

        // Update allocation
        $allocation->update([
            'ReleaseDate' => today(),
            'Status' => 'Inactive'
        ]);

        // Update occupancy
        $occupancy = RoomOccupancy::where('RoomID', $allocation->RoomID)->first();
        $room = Room::find($allocation->RoomID);

        if ($occupancy && $room) {
            $newCount = max(0, $occupancy->CurrentOccupancy - 1);

            $occupancy->update([
                'CurrentOccupancy' => $newCount,
                'VacantBeds' => $room->Capacity - $newCount,
                'Status' => $newCount > 0 ? 'Occupied' : 'Vacant'
            ]);
        }
    }

    public function index(Request $request)
    {
        // 🔄 AUTO EXPIRE OLD ALLOCATIONS
        // 🔄 AUTO RELEASE WITH OCCUPANCY UPDATE
        $expiredAllocations = RoomAllocation::whereNotNull('ReleaseDate')
            ->whereDate('ReleaseDate', '<=', today())
            ->where('Status', 'Active')
            ->get();

        foreach ($expiredAllocations as $allocation) {
            if ($allocation->Status === 'Active') {
                $this->releaseRoom($allocation);
            }
        }


        $query = RoomAllocation::with(['member', 'room']);

        // 🔍 SEARCH
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('member', function ($q) use ($search) {
                $q->where('Name', 'like', "%$search%")
                    ->orWhere('Phone', 'like', "%$search%")
                    ->orWhere('Course', 'like', "%$search%");
            });
        }

        // 🎯 STATUS FILTER
        if ($request->filled('status')) {
            $query->where('Status', $request->status);
        }

        // 🔃 SORT
        $sort = $request->sort == 'asc' ? 'asc' : 'desc';
        $query->orderBy('AllocationID', $sort);

        $allocations = $query->paginate(10)->withQueryString();

        return view('admin.allocations.index', compact('allocations'));
    }

    //  Show Allotment Form
    public function create()
    {
        $members = PGMember::orderBy('Name')->get();
        $rooms = Room::where('Status', 'Active')
            ->orderBy('RoomNumber')
            ->get();

        return view('admin.allocations.create', compact('members', 'rooms'));
    }

    // Store Allotment
    public function store(Request $request)
    {
        $request->validate([
            'MemberID' => 'required|exists:pgmember,MemberID',
            'RoomID' => 'required|exists:room,RoomID',
            'AllocationDate' => 'required|date'
        ]);

        $room = Room::find($request->RoomID);
        $occupancy = RoomOccupancy::where('RoomID', $request->RoomID)->first();

        // 🚫 Room Full Check
        if ($occupancy && $occupancy->CurrentOccupancy >= $room->Capacity) {
            return back()->with('error', 'Room is already full!');
        }

        // 🛑 FIND OLD ACTIVE ALLOTMENT
        $oldAllocation = RoomAllocation::where('MemberID', $request->MemberID)
            ->where('Status', 'Active')
            ->first();

        if ($oldAllocation) {
            $this->releaseRoom($oldAllocation);
        }

        // ✅ CREATE NEW ALLOTMENT
        RoomAllocation::create([
            'MemberID' => $request->MemberID,
            'RoomID' => $request->RoomID,
            'AllocationDate' => $request->AllocationDate,
            'ReleaseDate' => null,
            'Status' => 'Active'
        ]);

        // ⬆️ Increase NEW ROOM occupancy
        $currentCount = $occupancy ? $occupancy->CurrentOccupancy : 0;
        $newCount = $currentCount + 1;

        RoomOccupancy::updateOrCreate(
            ['RoomID' => $request->RoomID],
            [
                'CurrentOccupancy' => $newCount,
                'VacantBeds' => $room->Capacity - $newCount,
                'Status' => 'Occupied'
            ]
        );

        return redirect('/admin/allocations')
            ->with('success', 'Room allotted successfully');
    }

    public function release($id)
    {
        $allocation = RoomAllocation::findOrFail($id);

        if ($allocation->Status === 'Inactive') {
            return back()->with('error', 'This room is already released.');
        }

        $this->releaseRoom($allocation);

        return redirect('/admin/allocations')->with('success', 'Room released successfully');
    }

    public function memberHistory($id)
    {
        $member = PGMember::with([
            'payments',
            'roomAllocations.room'
        ])->findOrFail($id);

        $payments = $member->payments()->orderBy('PaymentDate', 'desc')->get();

        $totalPaid = $payments->where('Status', 'Paid')->sum('TotalAmount');
        $totalPending = $payments->where('Status', 'Pending')->sum('TotalAmount');

        return view('admin.payments.member_history', compact(
            'member',
            'payments',
            'totalPaid',
            'totalPending'
        ));
    }


}
