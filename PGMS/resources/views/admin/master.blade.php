<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title') | PGMS</title>

    <!--css-->
    <style>
        .fade-out {
            opacity: 0;
            transition: opacity 0.8s ease-out;
        }
    </style>


    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body>

    <!-- NAVBAR START -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/admin/dashboard">
                PG Management
            </a>

            <!-- Mobile toggle button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar links -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="/admin/dashboard">Dashboard</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/admin/rooms">Rooms</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/admin/members">Members</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/admin/allocations">Allotments</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/admin/payments">Payments</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/admin/staff">Staff</a>
                    </li>
                    <li class="nav-item">
                        <a href="/admin/work" class="nav-link">Work Allocation</a>
                    </li>

                    <li class="nav-item">
                        <a href="/admin/complaints" class="nav-link">Complaints</a>
                    </li>

                    <li class="nav-item">
                        <a href="/admin/notices" class="nav-link">Notice</a>
                    </li>

                    <li class="nav-item">
                        <a href="/admin/amenities" class="nav-link">Amenities</a>
                    </li>

                    <li class="nav-item">
                        <a href="/admin/reports" class="nav-link">Report</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-warning" href="/admin/logout">
                            Logout
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
    <!-- NAVBAR END -->

    <!-- PAGE CONTENT -->
    <div class="container mt-4">

        @include('components.alerts') {{-- GLOBAL ALERTS --}}

        @yield('body')

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    <script>
        setTimeout(function () {
            let alerts = document.querySelectorAll('.auto-close');

            alerts.forEach(function (alert) {
                alert.classList.add('fade-out'); // start fade

                setTimeout(function () {
                    let bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close(); // remove after fade
                }, 800); // same time as CSS transition
            });
        }, 3000); // wait 3 sec before fading
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



</body>

</html>