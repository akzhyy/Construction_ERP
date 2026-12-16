<aside class="app-sidebar" id="appSidebar">

    {{-- Brand --}}
    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="bi bi-buildings"></i>
        </div>
        <div class="brand-text">
            <h3>BuildPro</h3>
            <p>Construction ERP</p>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="sidebar-nav">

        <span class="nav-section">Main</span>

        <a href="{{ url('/dashboard') }}" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-door"></i>
            <span>Dashboard</span>
        </a>

        <span class="nav-section">Operations</span>

        {{-- Master Management --}}
        <a class="nav-link {{ request()->is('client*') ? 'active' : '' }}"
           data-bs-toggle="collapse" href="#masterMgmt"
           role="button" aria-expanded="{{ request()->is('client*') ? 'true' : 'false' }}"
           aria-controls="masterMgmt">
            <i class="bi bi-people"></i>
            <span>Master Management</span>
            <i class="bi bi-chevron-down nav-arrow"></i>
        </a>
        <div class="collapse nav-submenu {{ request()->is('client*') ? 'show' : '' }}" id="masterMgmt">
            <a href="{{ route('client.index') }}" class="nav-link">
                <i class="bi bi-person-lines-fill"></i>
                <span>Client Management</span>
            </a>
        </div>

        <a class="nav-link" data-bs-toggle="collapse" href="#purchaseMgmt" role="button"
           aria-expanded="false" aria-controls="purchaseMgmt">
            <i class="bi bi-cart"></i>
            <span>Purchase Management</span>
            <i class="bi bi-chevron-down nav-arrow"></i>
        </a>
        <div class="collapse nav-submenu" id="purchaseMgmt">
            <a href="#" class="nav-link"><i class="bi bi-receipt"></i><span>Purchase Orders</span></a>
            <a href="#" class="nav-link"><i class="bi bi-truck"></i><span>Suppliers</span></a>
        </div>

        <a class="nav-link" data-bs-toggle="collapse" href="#inventoryMgmt" role="button"
           aria-expanded="false" aria-controls="inventoryMgmt">
            <i class="bi bi-box-seam"></i>
            <span>Inventory &amp; Transfer</span>
            <i class="bi bi-chevron-down nav-arrow"></i>
        </a>
        <div class="collapse nav-submenu" id="inventoryMgmt">
            <a href="#" class="nav-link"><i class="bi bi-boxes"></i><span>Stock</span></a>
            <a href="#" class="nav-link"><i class="bi bi-arrow-left-right"></i><span>Transfers</span></a>
        </div>

        <a class="nav-link" data-bs-toggle="collapse" href="#projectMgmt" role="button"
           aria-expanded="false" aria-controls="projectMgmt">
            <i class="bi bi-building"></i>
            <span>Project Management</span>
            <i class="bi bi-chevron-down nav-arrow"></i>
        </a>
        <div class="collapse nav-submenu" id="projectMgmt">
            <a href="#" class="nav-link"><i class="bi bi-kanban"></i><span>Projects</span></a>
            <a href="#" class="nav-link"><i class="bi bi-people-fill"></i><span>Teams</span></a>
        </div>

        <a class="nav-link" data-bs-toggle="collapse" href="#financeMgmt" role="button"
           aria-expanded="false" aria-controls="financeMgmt">
            <i class="bi bi-currency-rupee"></i>
            <span>Expenses &amp; Accounts</span>
            <i class="bi bi-chevron-down nav-arrow"></i>
        </a>
        <div class="collapse nav-submenu" id="financeMgmt">
            <a href="#" class="nav-link"><i class="bi bi-wallet2"></i><span>Expenses</span></a>
            <a href="#" class="nav-link"><i class="bi bi-journal-text"></i><span>Ledger</span></a>
        </div>

        <span class="nav-section">Insights</span>

        <a href="#" class="nav-link">
            <i class="bi bi-bar-chart-line"></i>
            <span>Reports</span>
            <i class="bi bi-chevron-right nav-arrow"></i>
        </a>

    </nav>

    {{-- Bottom --}}
    <div class="sidebar-footer">
        <a href="#" class="nav-link">
            <i class="bi bi-gear"></i>
            <span>Settings</span>
        </a>
        <a href="#" class="nav-link nav-link-danger">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>
    </div>

</aside>

{{-- Mobile backdrop --}}
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>