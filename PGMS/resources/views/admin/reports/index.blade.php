@extends('admin.master')
@section('title') Admin Reports @endsection

@section('body')

    <h2 class="mb-4">Reports Dashboard</h2>

    @php
        $occupancyPercent = $totalBeds > 0 ? round(($occupiedBeds / $totalBeds) * 100) : 0;
    @endphp

    {{-- ================= MEMBERS & ROOMS ================= --}}
    <h5 class="mb-3 text-muted">Members & Rooms Overview</h5>

    <div class="progress mt-2 mb-2" style="height: 8px;">
        <div class="progress-bar bg-success" style="width: {{ $occupancyPercent  }}%"></div>
    </div>
    <small class="text-muted">{{ $occupancyPercent }}% Beds Occupied</small>

    <div class="row g-4 mb-4 mt-1">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <h6 class="text-muted">Total Members</h6>
                    <h2 class="fw-bold">{{ $totalMembers }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <h6 class="text-muted">Total Beds</h6>
                    <h2 class="fw-bold">{{ $totalBeds }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center bg-success text-white">
                <div class="card-body">
                    <h6>Occupied Beds</h6>
                    <h2 class="fw-bold">{{ $occupiedBeds }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center bg-secondary text-white">
                <div class="card-body">
                    <h6>Vacant Beds</h6>
                    <h2 class="fw-bold">{{ $vacantBeds }}</h2>
                </div>
            </div>
        </div>
    </div>


    {{-- ================= FINANCE ================= --}}
    <h5 class="mb-3 text-muted">Finance Summary</h5>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 bg-primary text-white text-center">
                <div class="card-body">
                    <h6>Total Payments Received</h6>
                    <h2 class="fw-bold">₹{{ number_format($totalPayments) }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 bg-danger text-white text-center">
                <div class="card-body">
                    <h6>Pending Payments</h6>
                    <h2 class="fw-bold">₹{{ number_format($pendingPayments) }}</h2>
                </div>
            </div>
        </div>
    </div>


    {{-- ================= OPERATIONS ================= --}}
    <h5 class="mb-3 text-muted">Operations</h5>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <h6 class="text-muted">Total Staff</h6>
                    <h2 class="fw-bold">{{ $totalStaff }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 bg-warning text-center">
                <div class="card-body">
                    <h6>Pending Work Tasks</h6>
                    <h2 class="fw-bold">{{ $pendingWorks }}</h2>
                </div>
            </div>
        </div>
    </div>


    {{-- ================= ISSUES ================= --}}
    <h5 class="mb-3 text-muted">Issues & Alerts</h5>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 bg-danger text-white text-center">
                <div class="card-body">
                    <h6>Open Complaints</h6>
                    <h2 class="fw-bold">{{ $openComplaints }}</h2>
                </div>
            </div>
        </div>
    </div>


    <hr class="my-4">

    <h5 class="mb-3 text-muted">Visual Reports</h5>

    <div class="row g-4">

        {{-- Bed Occupancy --}}
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="text-center">Bed Occupancy</h6>
                    <canvas id="bedChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Payments --}}
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="text-center">Payments Overview</h6>
                    <canvas id="paymentChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Complaints vs Work --}}
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="text-center">Complaints & Work Status</h6>
                    <canvas id="issueChart"></canvas>
                </div>
            </div>
        </div>

    </div>


    {{-- ================= SMART INSIGHTS ================= --}}
    <div class="alert alert-light border mt-4">
        <strong>System Insights:</strong>
        <ul class="mb-0">
            <li>Bed Occupancy is at <strong>{{ $occupancyPercent }}%</strong></li>
            <li>Total Pending Payments: <strong>₹{{ number_format($pendingPayments) }}</strong></li>
            <li>There are <strong>{{ $openComplaints }}</strong> unresolved complaints</li>
            <li><strong>{{ $pendingWorks }}</strong> staff tasks are still pending</li>
        </ul>
    </div>


    {{-- ================= CHART SCRIPTS ================= --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Bed Chart
        new Chart(document.getElementById('bedChart'), {
            type: 'doughnut',
            data: {
                labels: ['Occupied Beds', 'Vacant Beds'],
                datasets: [{
                    data: [{{ $occupiedBeds }}, {{ $vacantBeds }}],
                    backgroundColor: ['#198754', '#6c757d']
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } }
            }
        });

        // Payment Chart
        new Chart(document.getElementById('paymentChart'), {
            type: 'bar',
            data: {
                labels: ['Received', 'Pending'],
                datasets: [{
                    data: [{{ $totalPayments }}, {{ $pendingPayments }}],
                    backgroundColor: ['#0d6efd', '#dc3545']
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });

        // Issue Chart
        new Chart(document.getElementById('issueChart'), {
            type: 'pie',
            data: {
                labels: ['Open Complaints', 'Pending Works'],
                datasets: [{
                    data: [{{ $openComplaints }}, {{ $pendingWorks }}],
                    backgroundColor: ['#dc3545', '#ffc107']
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    </script>

@endsection