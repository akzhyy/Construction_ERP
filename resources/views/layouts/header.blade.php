<header class="app-header">

    {{-- Left: mobile toggle + page title --}}
    <div class="header-left">
        <button class="icon-btn d-lg-none" id="sidebarToggle" aria-label="Toggle sidebar">
            <i class="bi bi-list"></i>
        </button>

        <div class="header-title">
            <h1>@yield('page-title', 'Dashboard')</h1>
            <p>@yield('page-subtitle', 'Overview of your construction operations')</p>
        </div>
    </div>

    {{-- Right: search, notifications, profile --}}
    <div class="header-right">

        <div class="header-search d-none d-md-flex">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Search projects, clients, invoices…">
        </div>

        <button class="icon-btn" aria-label="Notifications">
            <i class="bi bi-bell"></i>
            <span class="badge-dot"></span>
        </button>

        <button class="icon-btn" aria-label="Messages">
            <i class="bi bi-chat-dots"></i>
        </button>

        <div class="dropdown">
            <button class="profile-btn" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="profile-meta d-none d-md-block">
                    <strong>Admin</strong>
                </span>
                <i class="bi bi-chevron-down"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-premium">
                <li><a class="dropdown-item" href="#"><i class="bi bi-gear"></i> Settings</a></li>
                <li><hr class="dropdown-divider"></li>                    <a class="dropdown-item text-danger" href="#">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </div>

    </div>

</header>