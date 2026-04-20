<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PGMember;
use App\Models\Room;
use App\Models\RoomAllocation;
use App\Models\Payment;
use App\Models\Staff;
use App\Models\WorkAllocation;
use App\Models\Complain;
class AdminReportController extends Controller
{
    //
    public function index()
    {
        $totalMembers = PGMember::count();

        $totalBeds = Room::sum('capacity');

        $occupiedBeds = RoomAllocation::where('Status', 'Active')->count();

        $vacantBeds = $totalBeds - $occupiedBeds;

        $totalPayments = Payment::where('Status', 'Paid')->sum('TotalAmount');

        $pendingPayments = Payment::where('Status', 'Pending')->sum('TotalAmount');

        $totalStaff = Staff::count();

        $pendingWorks = WorkAllocation::where('Status', '!=', 'Completed')->count();

        $openComplaints = Complain::where('Status', '!=', 'Resolved')->count();

        return view('admin.reports.index', compact(
            'totalMembers',
            'totalBeds',
            'occupiedBeds',
            'vacantBeds',
            'totalPayments',
            'pendingPayments',
            'totalStaff',
            'pendingWorks',
            'openComplaints'
        ));
    }
}
