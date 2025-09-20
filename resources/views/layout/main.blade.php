<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>ERP Demo</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --sidebar-w: 240px;
        }

        body {
            min-height: 100vh;
        }

        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: #2a55ff;
            color: #fff;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.9);
        }

        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
        }

        .content {
            padding: 20px;
            flex-grow: 1;
        }

        .sidebar hr {
            border-color: rgba(255, 255, 255, 0.2);
        }

        .sidebar-footer {
            margin-top: auto;
            font-size: 0.85rem;
            color: #ddd;
        }

        .custom-alert {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #f44336;
            color: #fff;
            padding: 10px 15px;
            border-radius: 8px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            font-family: Arial, sans-serif;
            font-size: 14px;
            z-index: 9999;
            opacity: 0;
            transform: translateY(-20px);
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .custom-alert.show {
            opacity: 1;
            transform: translateY(0);
        }

        .profile-logo {
            font-size: 24px;
            color: #fff;
            /* white logo */
            border: 2px solid #fff;
            /* white circle */
            border-radius: 100%;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @yield('style')
    </style>
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar d-flex flex-column p-3">
            <div class="d-flex align-items-center mb-3">
                <a href="{{ url('/settings') }}" style="background: transparent; border: none;">
                    <i class="bi bi-gear-fill fs-3 me-2" style="color: #ddd"></i></a>

                <div style="display: flex; align-items: center; gap: 10px;">
                    <!-- Title and subtitle -->
                    <div>
                        <strong>ERP SYSTEM</strong><br>
                        <small class="text-white-50">Single-file prototype</small>
                    </div>

                    <!-- Profile logo -->
                    <div class="profile-logo">
                        <i class="bi bi-person"></i>
                    </div>
                </div>
            </div>
            <hr>
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="{{ url('/dashboard') }}" class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ url('/inventory') }}" class="nav-link {{ Request::is('inventory*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam me-2"></i>Inventory
                    </a>
                </li>
                <li>
                    <a href="{{ url('/sales') }}" class="nav-link {{ Request::is('sales*') ? 'active' : '' }}">
                        <i class="bi bi-cart me-2"></i>Sales
                    </a>
                </li>
                <li>
                    <a href="{{ url('/purchases') }}" class="nav-link {{ Request::is('purchases*') ? 'active' : '' }}">
                        <i class="bi bi-bag me-2"></i>Purchases
                    </a>
                </li>
                <li>
                    <a href="{{ url('/hr') }}" class="nav-link {{ Request::is('hr*') ? 'active' : '' }}">
                        <i class="bi bi-people me-2"></i>HR
                    </a>
                </li>
                <li>
                    <a href="{{ url('/reports') }}" class="nav-link {{ Request::is('reports*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text me-2"></i>Reports
                    </a>
                </li>
            </ul>
            <hr>
            <div class="sidebar-footer">
                Logged in as
                <strong>
                    @if (Auth::check())
                        {{ Auth::user()->email }}
                    @else
                        Guest
                    @endif
                </strong>

                <div class="mt-2">
                    <a href="{{ url('/auth/logout') }}" class="btn btn-sm btn-light">Logout</a>

                </div>
            </div>
        </nav>
        <div id="alertBox" class="custom-alert">Right click is disabled!</div>

        <!-- Content -->
        <main class="content">
            @yield('content')
        </main>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script>
        function showAlert(message) {
            const alertBox = document.getElementById("alertBox");
            alertBox.textContent = message;
            alertBox.classList.add("show");

            // Auto hide after 3 seconds
            setTimeout(() => {
                alertBox.classList.remove("show");
            }, 3000);
        }

        // Disable right-click
        document.addEventListener("contextmenu", function(e) {
            e.preventDefault();
            showAlert("Right click is disabled!");
        });

        // Disable certain key combinations
        document.addEventListener("keydown", function(e) {
            if (e.keyCode == 123) { // F12
                e.preventDefault();
                showAlert("F12 is disabled!");
            }
            if (e.ctrlKey && e.shiftKey && (e.keyCode == 73 || e.keyCode == 74 || e.keyCode == 67)) {
                e.preventDefault();
                showAlert("Inspect is disabled!");
            }
            if (e.ctrlKey && e.keyCode == 85) {
                e.preventDefault();
                showAlert("View Source is disabled!");
            }
            if (e.ctrlKey && e.keyCode == 83) {
                e.preventDefault();
                showAlert("Save Page is disabled!");
            }
        });
    </script>


    @yield('scripts')
</body>

</html>
