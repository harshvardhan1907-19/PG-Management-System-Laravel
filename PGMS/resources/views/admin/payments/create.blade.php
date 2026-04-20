@extends('admin.master')

@section('title') Add Payment @endsection

@section('body')

<h2 class="mb-4">Add New Payment</h2>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="/admin/payments" method="POST">
    @csrf

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label">Member</label>
            <select name="MemberID" class="form-select" required>
                <option value="">-- Select Member --</option>
                @foreach($members as $member)
                    <option value="{{ $member->MemberID }}">
                    {{ $member->Name }} (Room: {{ $member->activeAllocation->room->RoomNumber ?? 'N/A' }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Month</label>
            <select name="Month" class="form-select" required>
                @foreach(['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'] as $member)
                    <option value="{{ $member }}" {{ date('M')==$member?'selected':'' }}>
                        {{ $member }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-4">
            <label class="form-label">Rent Amount</label>
            <input type="number" step="0.01" name="RentAmount" class="form-control" required>
        </div>

        <div class="col-md-4">
            <label class="form-label">Fine Amount</label>
            <input type="number" step="0.01" name="FineAmount" value="0" class="form-control">
        </div>

        <div class="col-md-4">
            <label class="form-label">Total Amount</label>
            <input type="number" step="0.01" id="TotalAmount" class="form-control" readonly>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label">Payment Mode</label>
            <select name="PaymentMode" class="form-select" required>
                <option value="Cash">Cash</option>
                <option value="UPI">UPI</option>
                <option value="Card">Card</option>
                <option value="Bank Transfer">Bank Transfer</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Status</label>
            <select name="Status" class="form-select" required>
                <option value="Paid">Paid</option>
                <option value="Pending">Pending</option>
            </select>
        </div>
    </div>

    <button type="submit" class="btn btn-success">Save Payment</button>
    <a href="/admin/payments" class="btn btn-secondary">Cancel</a>
</form>

@endsection

@section('scripts')
<script>
    const rentInput = document.querySelector('input[name="RentAmount"]');
    const fineInput = document.querySelector('input[name="FineAmount"]');
    const totalField = document.getElementById('TotalAmount');

    function calculateTotal() {
        let rent = parseFloat(rentInput.value) || 0;
        let fine = parseFloat(fineInput.value) || 0;
        totalField.value = (rent + fine).toFixed(2);
    }

    rentInput.addEventListener('input', calculateTotal);
    fineInput.addEventListener('input', calculateTotal);

    calculateTotal();
</script>
@endsection
