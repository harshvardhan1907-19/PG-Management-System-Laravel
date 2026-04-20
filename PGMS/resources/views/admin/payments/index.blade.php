@extends('admin.master')

@section('title') Payments @endsection

@section('body')

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show auto-close" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    <!-- Success message (allocation jaisa commented tha, agar chahiye to uncomment kar dena) -->
    <!-- @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show auto-close" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif -->

    <div class="container-fluid mb-3">
        <div class="row align-items-center">

            <!-- Left: Title -->
            <div class="col-md-3 text-start">
                <h2 class="mb-0">Payments</h2>
            </div>

            <!-- Center: Search + Filters -->
            <div class="col-md-6 text-center">
                <form method="GET" action="/admin/payments" class="d-flex justify-content-center gap-2 flex-wrap">

                    <!-- Search -->
                    <input type="text" name="search" class="form-control w-auto" placeholder="Member Name / Phone"
                        value="{{ request('search') }}" style="min-width: 200px;">

                    <!-- Month -->
                    <select name="month" class="form-select w-auto">
                        <option value="">All Months</option>
                        @foreach(['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'] as $m)
                            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>

                    <!-- Status -->
                    <select name="status" class="form-select w-auto">
                        <option value="">All Status</option>
                        <option value="Paid" {{ request('status') == 'Paid' ? 'selected' : '' }}>Paid</option>
                        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    </select>

                    <button class="btn btn-primary">Filter</button>
                    <a href="/admin/payments" class="btn btn-secondary">Reset</a>
                </form>
            </div>

            <!-- Right: Add Button -->
            <div class="col-md-3 text-end">
                <a href="/admin/payments/create" class="btn btn-success">
                    + Add Payment
                </a>
            </div>

        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Payment ID</th>
                    <th>Member</th>
                    <th>Room</th>
                    <th>Month</th>
                    <th>Rent</th>
                    <th>Fine</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>Mode</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $p)
                    <tr>
                        <td>{{ $p->PaymentID }}</td>
                        <td>{{ $p->member->Name }}</td>
                        <td>{{ $p->member->activeAllocation->room->RoomNumber ?? 'N/A' }}</td>
                        <td>{{ $p->Month }}</td>
                        <td>₹{{ $p->RentAmount }}</td>
                        <td>₹{{ $p->FineAmount }}</td>
                        <td><strong>₹{{ $p->TotalAmount }}</strong></td>
                        <td>{{ $p->PaymentDate }}</td>
                        <td>{{ $p->PaymentMode }}</td>
                        <td>
                            <span class="badge {{ $p->Status == 'Paid' ? 'bg-success' : 'bg-warning' }}">
                                {{ $p->Status }}
                            </span>
                        </td>
                        <td>
                            <!-- Buttons same size aur alignment ke liye btn-sm uniform -->
                            <a href="/admin/payments/{{ $p->PaymentID }}" class="btn btn-sm btn-info">View</a>
                            <a href="/admin/payments/{{ $p->PaymentID }}/edit" class="btn btn-sm btn-warning">Edit</a>
                            <a href="/admin/members/{{ $p->MemberID }}/payments" class="btn btn-sm btn-secondary">History</a>

                            <form action="{{ route('payments.destroy', $p->PaymentID) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this payment?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $payments->links() }}
    </div>

@endsection