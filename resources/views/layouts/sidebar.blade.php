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
        @php
            $masterOpen = request()->is('client*') || request()->is('customer-billing*');
        @endphp
        <a class="nav-link {{ $masterOpen ? 'active' : '' }}"
            data-sidebar-toggle href="#masterMgmt"
            role="button" aria-expanded="{{ $masterOpen ? 'true' : 'false' }}"
            aria-controls="masterMgmt">
            <i class="bi bi-people"></i>
            <span>Master Management</span>
            <i class="bi bi-chevron-down nav-arrow {{ $masterOpen ? 'rotated' : '' }}"></i>
        </a>
        <div class="collapse nav-submenu {{ $masterOpen ? 'show' : '' }}" id="masterMgmt">
            <a href="{{ route('client.index') }}" class="nav-link {{ request()->is('client*') ? 'active' : '' }}">
                <i class="bi bi-person-lines-fill"></i>
                <span>Client Management</span>
            </a>
            <a href="{{ route('customer-billing.index') }}"
                class="nav-link {{ request()->is('customer-billing*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>
                <span>Client Billing</span>
            </a>
        </div>

        {{-- Project Management --}}
        @php $projectOpen = request()->is('project-management*'); @endphp
        <a class="nav-link {{ $projectOpen ? 'active' : '' }}" data-sidebar-toggle href="#projectMgmt" role="button"
            aria-expanded="{{ $projectOpen ? 'true' : 'false' }}" aria-controls="projectMgmt">
            <i class="bi bi-building"></i>
            <span>Project Management</span>
            <i class="bi bi-chevron-down nav-arrow {{ $projectOpen ? 'rotated' : '' }}"></i>
        </a>

        <div class="collapse nav-submenu {{ $projectOpen ? 'show' : '' }}" id="projectMgmt">
            <a href="{{ route('projects.index') }}" class="nav-link {{ request()->is('project-management*') ? 'active' : '' }}">
                <i class="bi bi-diagram-3"></i>
                <span>Projects</span>
            </a>
        </div>

        {{-- Purchase Management --}}
        @php $purchaseOpen = request()->is('purchase-orders*') || request()->is('suppliers*') || request()->is('supplier*'); @endphp
        <a class="nav-link {{ $purchaseOpen ? 'active' : '' }}" data-sidebar-toggle href="#purchaseMgmt" role="button"
            aria-expanded="{{ $purchaseOpen ? 'true' : 'false' }}" aria-controls="purchaseMgmt">
            <i class="bi bi-cart"></i>
            <span>Purchase Management</span>
            <i class="bi bi-chevron-down nav-arrow {{ $purchaseOpen ? 'rotated' : '' }}"></i>
        </a>
        <div class="collapse nav-submenu {{ $purchaseOpen ? 'show' : '' }}" id="purchaseMgmt">
            <a href="{{ route('purchase-orders.index') }}" class="nav-link {{ request()->is('purchase-orders*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i>
                <span>Purchase Orders</span>
            </a>
            <a href="{{ route('supplier.index') }}" class="nav-link {{ request()->is('supplier*') ? 'active' : '' }}">
                <i class="bi bi-truck"></i>
                <span>Suppliers</span>
            </a>
        </div>

        {{-- Inventory & Transfer --}}
        <a class="nav-link" data-sidebar-toggle href="#inventoryMgmt" role="button"
            aria-expanded="false" aria-controls="inventoryMgmt">
            <i class="bi bi-box-seam"></i>
            <span>Inventory &amp; Transfer</span>
            <i class="bi bi-chevron-down nav-arrow"></i>
        </a>
        <div class="collapse nav-submenu" id="inventoryMgmt">
            <a href="#" class="nav-link"><i class="bi bi-boxes"></i><span>Stock</span></a>
            <a href="#" class="nav-link"><i class="bi bi-arrow-left-right"></i><span>Transfers</span></a>
        </div>

        {{-- Expenses & Accounts --}}
        <a class="nav-link" data-sidebar-toggle href="#financeMgmt" role="button"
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

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link nav-link-danger" style="width:100%; border:0; background:none; text-align:left;">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>

</aside>

{{-- Mobile backdrop --}}
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

{{-- Sidebar JS: dropdowns + mobile toggle --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {

        // ---- Sidebar dropdowns (vanilla, no Bootstrap dependency) ----
        document.querySelectorAll('.sidebar-nav [data-sidebar-toggle]').forEach(trigger => {
            trigger.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();

                const selector = trigger.getAttribute('href');
                const target = selector ? document.querySelector(selector) : null;
                if (!target) return;

                const isOpen = target.classList.contains('show');

                // Close all other submenus
                document.querySelectorAll('.sidebar-nav .nav-submenu.show').forEach(el => {
                    if (el !== target) {
                        el.classList.remove('show');
                        const parent = el.previousElementSibling;
                        if (parent) {
                            parent.setAttribute('aria-expanded', 'false');
                            parent.querySelector('.nav-arrow')?.classList.remove('rotated');
                        }
                    }
                });

                // Toggle this one
                target.classList.toggle('show', !isOpen);
                trigger.setAttribute('aria-expanded', String(!isOpen));
                trigger.querySelector('.nav-arrow')?.classList.toggle('rotated', !isOpen);
            });
        });

        // ---- Mobile sidebar toggle ----
        const sidebar = document.getElementById('appSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const toggle = document.getElementById('sidebarToggle');

        function closeSidebar() {
            sidebar?.classList.remove('is-open');
            backdrop?.classList.remove('is-open');
        }

        toggle?.addEventListener('click', () => {
            sidebar?.classList.toggle('is-open');
            backdrop?.classList.toggle('is-open');
        });
        backdrop?.addEventListener('click', closeSidebar);

    });
</script>
@endpush