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

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    <style>
        /* Dashboard Layout - ORPP Colors */
        body {
            display: flex;
            flex-direction: column;
            height: 100vh;
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: #f7f9fb;
        }

        .sidebar {
            width: 250px;
            background-color: #fff;
            color: #002147;
            position: fixed;
            height: 100%;
            padding-top: 20px;
            transition: width 0.3s;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #002147;
        }

        .sidebar a {
            color: #002147;
            padding: 10px 15px;
            text-decoration: none;
            display: block;
            border-radius: 6px;
            transition: all 0.3s;
        }

        .sidebar a:hover {
            background-color: #002147;
            color: #fff;
        }

        .nav-link.active {
            background-color: #002147;
            color: #fff;
            font-weight: 600;
        }

        .topbar {
            background-color: #002147;
            color: white;
            padding: 10px 15px;
            position: fixed;
            width: calc(100% - 250px);
            top: 0;
            left: 250px;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .topbar .btn-light {
            background-color: #ffffff;
            color: #002147;
            border: none;
            transition: all 0.3s;
        }

        .topbar .btn-light:hover {
            background-color: #e6e6e6;
        }

        .content {
            margin-left: 250px;
            padding-top: 80px;
            flex: 1;
            background-color: #f7f9fb;
            padding: 20px;
            transition: margin-left 0.3s;
        }

        .btn-primary {
            background-color: #002147;
            border-color: #002147;
            color: #fff;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background-color: #004080;
            border-color: #004080;
        }

        .modal-header.bg-primary {
            background-color: #002147 !important;
            color: #fff;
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
                margin-top: 60px;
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
                <a class="nav-link {{ request()->is('admin/job-listings') ? 'active' : '' }}" href="/admin/job-listings">Job Listings</a>
            </li>
            @else
            <li class="nav-item">
                <a class="nav-link {{ request()->is('profile') ? 'active' : '' }}" href="/profile">Profile</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('applications') ? 'active' : '' }}" href="/applications">Job Vacancies</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('my-applications') ? 'active' : '' }}" href="/my-applications">My Applications</a>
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
            <button class="btn btn-light dropdown-toggle" type="button" id="profileDropdown" data-bs-toggle="dropdown"
                aria-expanded="false">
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

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <script>
        // Toggle sidebar visibility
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

    <!-- Logout Confirmation Modal -->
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
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                    <button type="button" class="btn btn-primary"
                        onclick="document.getElementById('logout-form').submit();">
                        Yes
                    </button>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
