<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'BuildPro ERP')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Theme -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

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

        <div class="app-main">

            @include('layouts.header')

            <main class="app-content">
                @yield('content')
            </main>

            <footer class="app-footer">
                <span>&copy; {{ date('Y') }} BuildPro ERP · Construction Company</span>
                <span class="text-muted">v1.0</span>
            </footer>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>


</html>