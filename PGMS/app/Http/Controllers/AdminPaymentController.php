<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\PGMember;
use App\Models\RoomAllocation;
class AdminPaymentController extends Controller
{
    //payment list
    public function index(Request $request)
    {
        $query = Payment::with([
            'member.activeAllocation.room'
        ]);

        // Search by member name
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('member', function ($q) use ($search) {
                $q->where('Name', 'like', "%$search%");
            });
        }

        // Status Filter
        if ($request->filled('status')) {
            $query->where('Status', $request->status);
        }

        // Month Filter
        if ($request->filled('month')) {
            $query->where('Month', $request->month);
        }

        $payments = $query->orderBy('PaymentDate', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.payments.index', compact('payments'));
    }


    // Show Create Form
    public function create()
    {
        $members = PGMember::with([
            'activeAllocation.room'
        ])->orderBy('Name')->get();
        return view('admin.payments.create', compact('members'));
    }

    // Store Payment
    public function store(Request $request)
    {
        $request->validate([
            'MemberID' => 'required|exists:pgmember,MemberID',
            'Month' => 'required',
            'RentAmount' => 'required|numeric|min:0',
            'FineAmount' => 'nullable|numeric|min:0',
            'PaymentMode' => 'required',
            'Status' => 'required'
        ]);

        $total = $request->RentAmount + ($request->FineAmount ?? 0);

        Payment::create([
            'MemberID' => $request->MemberID,
            'Month' => $request->Month,
            'RentAmount' => $request->RentAmount,
            'FineAmount' => $request->FineAmount ?? 0,
            'TotalAmount' => $total,
            'PaymentDate' => now(),
            'PaymentMode' => $request->PaymentMode,
            'Status' => $request->Status
        ]);

        return redirect('/admin/payments')->with('success', 'Payment recorded successfully');
    }

    public function edit($id)
    {
        $payment = Payment::findOrFail($id);
        $members = PGMember::orderBy('Name')->get();
        return view('admin.payments.edit', compact('payment', 'members'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'MemberID' => 'required|exists:pgmember,MemberID',
            'Month' => 'required',
            'RentAmount' => 'required|numeric|min:0',
            'FineAmount' => 'nullable|numeric|min:0',
            'PaymentMode' => 'required',
            'Status' => 'required'
        ]);

        $payment = Payment::findOrFail($id);

        $total = $request->RentAmount + ($request->FineAmount ?? 0);

        $payment->update([
            'MemberID' => $request->MemberID,
            'Month' => $request->Month,
            'RentAmount' => $request->RentAmount,
            'FineAmount' => $request->FineAmount ?? 0,
            'TotalAmount' => $total,
            'PaymentMode' => $request->PaymentMode,
            'Status' => $request->Status
        ]);

        return redirect('/admin/payments')
            ->with('success', 'Payment updated successfully');
    }

    public function destroy($id)
    {
        Payment::destroy($id);
        return back()->with('success', 'Payment deleted');
    }

    public function show($id)
    {
        $payment = Payment::with(['member'])->findOrFail($id);
        return view('admin.payments.show', compact('payment'));
    }

    public function memberHistory($id)
    {
        $member = PGMember::with([
            'payments',
            'roomAllocations.room',
            'activeAllocation.room'
        ])->findOrFail($id);

        $payments = $member->payments()
            ->orderBy('PaymentDate', 'desc')
            ->get();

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
