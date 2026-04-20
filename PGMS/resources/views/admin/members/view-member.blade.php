@extends('admin.master')

@section('title') Member Details @endsection

@section('body')

    <h3 class="mb-3">Member Details</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered">
                <tr>
                    <th>Name</th>
                    <td>{{ $PGMember->Name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $PGMember->Email }}</td>
                </tr>
                <tr>
                    <th>Aadhaar</th>
                    <td>{{ $PGMember->AdhaarNumber }}</td>
                </tr>
                <tr>
                    <th>Phone</th>
                    <td>{{ $PGMember->Phone }}</td>
                </tr>
                <tr>
                    <th>Parent Mobile</th>
                    <td>{{ $PGMember->ParentsMobile }}</td>
                </tr>
                <tr>
                    <th>Course</th>
                    <td>{{ $PGMember->Course }}</td>
                </tr>
                <tr>
                    <th>DOB</th>
                    <td>{{ $PGMember->DOB }}</td>
                </tr>
                <tr>
                    <th>Gender</th>
                    <td>{{ $PGMember->Gender == 'M' ? 'Male' : 'Female' }}</td>
                </tr>
                <tr>
                    <th>Address</th>
                    <td>{{ $PGMember->Address }}</td>
                </tr>
                <tr>
                    <th>Pincode</th>
                    <td>{{ $PGMember->Pincode }}</td>
                </tr>
                <tr>
                    <th>Join Date</th>
                    <td>{{ $PGMember->JoinDate }}</td>
                </tr>
            </table>
            <div class="mt-3">
                <a href="/admin/members/{{ $PGMember->MemberID }}/edit" class="btn btn-warning">Edit</a>
                <a href="/admin/members" class="btn btn-secondary">Back</a>
            </div>

        </div>
    </div>

@endsection