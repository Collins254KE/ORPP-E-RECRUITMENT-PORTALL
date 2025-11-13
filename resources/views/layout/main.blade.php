<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>ORPP - E-RECRUITMENT PORTAL</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="{{ asset('assets/img/favicon.ico') }}" rel="icon">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    <style>
        body {
            display: flex;
            min-height: 100vh;
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: #f5f7fa; /* light neutral background like login page */
        }

        .sidebar {
            width: 250px;
            background-color: #0047ab; /* ORPP dark blue */
            color: #fff;
            position: fixed;
            height: 100%;
            padding-top: 20px;
            transition: width 0.3s;
        }

        .sidebar h2 {
            color: #fff;
            text-align: center;
            font-weight: 700;
            margin-bottom: 30px;
        }

        .sidebar a {
            color: #cce0ff; /* lighter blue links */
            padding: 10px 20px;
            text-decoration: none;
            display: block;
            transition: all 0.3s;
            border-radius: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #007bff;
            color: #fff;
        }

        .topbar {
            background-color: #007bff; /* ORPP primary blue */
            color: #fff;
            padding: 10px 20px;
            position: fixed;
            width: calc(100% - 250px);
            top: 0;
            left: 250px;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        .topbar .btn-light {
            background-color: #ffffff;
            color: #007bff;
            border: none;
        }

        .content {
            margin-left: 250px;
            padding: 80px 30px 30px 30px; /* top padding for fixed topbar */
            flex: 1;
            background-color: #f5f7fa;
            transition: margin-left 0.3s;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .topbar {
                left: 200px;
                width: calc(100% - 200px);
            }

            .content {
                margin-left: 200px;
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                width: 100%;
                position: relative;
            }

            .topbar {
                left: 0;
                width: 100%;
            }

            .content {
                margin-left: 0;
                padding-top: 100px;
            }
        }
    </style>

    @yield('styles')
</head>

<body>
    <nav class="sidebar">
        <h2>ORPP Portal</h2>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard">Home</a>
            </li>
            @if(Auth::user()->is_staff && (Auth::user()->role == 'admin' || Auth::user()->role == 'hr'))
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/job-listings') ? 'active' : '' }}"
                    href="/admin/job-listings">Job Listings</a>
            </li>
            @else
            <li class="nav-item">
                <a class="nav-link {{ request()->is('profile') ? 'active' : '' }}" href="/profile">Profile</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('applications') ? 'active' : '' }}" href="/applications">Job
                    Vacancies</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('my-applications') ? 'active' : '' }}"
                    href="/my-applications">My Applications</a>
            </li>
            <li class="nav-item">
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">Logout</a>
            </li>
            @endif
        </ul>
    </nav>

    <div class="topbar">
        <button class="btn btn-light" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>

        <div class="dropdown">
            <button class="btn btn-light dropdown-toggle" type="button" id="profileDropdown"
                data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                <li class="dropdown-header">Welcome, {{ Auth::user()->name }}</li>
                <li><a class="dropdown-item" href="/profile">Profile</a></li>
                <li>
                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">Logout</a>
                </li>
            </ul>
        </div>
    </div>

    <div class="content">
        <main>
            @yield('content')
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function () {
            const sidebar = document.querySelector('.sidebar');
            const topbar = document.querySelector('.topbar');
            const content = document.querySelector('.content');

            if (sidebar.style.display === 'none' || sidebar.style.display === '') {
                sidebar.style.display = 'block';
                content.style.marginLeft = '250px';
                topbar.style.width = 'calc(100% - 250px)';
                topbar.style.left = '250px';
            } else {
                sidebar.style.display = 'none';
                content.style.marginLeft = '0';
                topbar.style.width = '100%';
                topbar.style.left = '0';
            }
        });
    </script>

    @yield('scripts')
    @stack('scripts')

    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <i class="bi bi-exclamation-triangle text-warning" style="font-size: 2rem;"></i>
                    <p class="mt-3 mb-0">Are you sure you want to log out of the ORPP E-Recruitment Portal?</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No, Stay Logged In</button>
                    <button type="button" class="btn btn-primary"
                        onclick="document.getElementById('logout-form').submit();">Yes, Log Out</button>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
