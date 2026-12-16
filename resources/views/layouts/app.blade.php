<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BuildPro ERP</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <div class="d-flex">

        <!-- Sidebar -->
        <div class="sidebar">

            <!-- Branding -->
            <div class="sidebar-brand">
                <i class="bi bi-buildings"></i>
                <h3>BuildPro ERP</h3>
                <p>Construction Company</p>
            </div>

            <!-- Main Navigation -->
            <nav class="sidebar-menu">

                <a href="{{ route('dashboard') }}" class="sidebar-link">
                    <i class="bi bi-house-door-fill"></i>
                    <span>Dashboard</span>
                </a>


                <!-- MASTER MANAGEMENT (dropdown) -->
                <a class="sidebar-link"
                    data-bs-toggle="collapse"
                    href="#masterMgmt"
                    role="button"
                    aria-expanded="false"
                    aria-controls="masterMgmt">

                    <i class="bi bi-people-fill"></i>
                    <span>Master Management</span>
                    <i class="bi bi-chevron-down menu-arrow"></i>
                </a>

                <div class="collapse sidebar-submenu" id="masterMgmt">

                    <a href="{{ route('client.index') }}" class="sidebar-link">
                        <i class="bi bi-person-lines-fill"></i>
                        <span>Client Management</span>
                    </a>

                </div>

                <!-- CUSTOMER BILLING -->
                <a href="{{ route('customer-billing.index') }}" class="sidebar-link">
                    <i class="bi bi-receipt"></i>
                    <span>Customer Billing</span>
                </a>

                <a href="#" class="sidebar-link">
                    <i class="bi bi-cart-fill"></i>
                    <span>Purchase Management</span>
                    <i class="bi bi-chevron-down menu-arrow"></i>
                </a>

                <a href="#" class="sidebar-link">
                    <i class="bi bi-box-seam-fill"></i>
                    <span>Inventory & Stock Transfer</span>
                    <i class="bi bi-chevron-down menu-arrow"></i>
                </a>

                <a href="#" class="sidebar-link">
                    <i class="bi bi-building"></i>
                    <span>Project Management</span>
                    <i class="bi bi-chevron-down menu-arrow"></i>
                </a>

                <a href="#" class="sidebar-link">
                    <i class="bi bi-currency-rupee"></i>
                    <span>Expenses & Accounts</span>
                    <i class="bi bi-chevron-down menu-arrow"></i>
                </a>

                <a href="#" class="sidebar-link">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i>
                    <span>Reports</span>
                    <i class="bi bi-chevron-right menu-arrow"></i>
                </a>

            </nav>

            <!-- Bottom Navigation -->
            <div class="sidebar-bottom">

                <a href="#" class="sidebar-link">
                    <i class="bi bi-gear-fill"></i>
                    <span>Settings</span>
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="sidebar-link">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </button>
                </form>

            </div>

        </div>

        <!-- Main Content -->
        <div class="main-content">

            @yield('content')

        </div>


    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>


</html>