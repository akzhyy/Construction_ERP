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

            @php
                $inventoryOpen = request()->routeIs(
                'inventory.*',
                'items.*',
                'item-categories.*',
                'warehouses.*',
                'stock-in.*',
                'stock-out.*',
                'stock-transfers.*',
                'stock-ledger.*'
                );

                $itemManagementOpen = request()->routeIs(
                'items.*',
                'item-categories.*'
                );

                $stockTransactionsOpen = request()->routeIs(
                 'stock-in.*',
                 'stock-out.*',
                 'stock-transfers.*'
                );
            @endphp

        <a class="nav-link {{ $inventoryOpen ? 'active' : '' }}"
           data-sidebar-toggle
           href="#inventoryMgmt"
           role="button"
           aria-expanded="{{ $inventoryOpen ? 'true' : 'false' }}"
           aria-controls="inventoryMgmt">

        <i class="bi bi-box-seam"></i><span>Inventory &amp; Transfer</span>
        <i class="bi bi-chevron-down nav-arrow {{ $inventoryOpen ? 'rotated' : '' }}"></i></a>

        <div class="collapse nav-submenu {{ $inventoryOpen ? 'show' : '' }}"
            id="inventoryMgmt">

        {{-- 1. Inventory Dashboard --}}
        <a href="{{ route('inventory.index') }}"
           class="nav-link {{ request()->routeIs('inventory.index') ? 'active' : '' }}">
           <i class="bi bi-speedometer2"></i>
           <span>Inventory Dashboard</span>
        </a>

        {{-- 2. Item Management --}}
        <a class="nav-link {{ $itemManagementOpen ? 'active' : '' }}"
           data-sidebar-toggle
           href="#itemManagement"
           role="button"
           aria-expanded="{{ $itemManagementOpen ? 'true' : 'false' }}"
           aria-controls="itemManagement">

           <i class="bi bi-box"></i>
           <span>Item Management</span>
           <i class="bi bi-chevron-down nav-arrow {{ $itemManagementOpen ? 'rotated' : '' }}"></i>
           </a>

         <div class="collapse nav-submenu {{ $itemManagementOpen ? 'show' : '' }}"
         id="itemManagement">

        <a href="{{ route('items.index') }}"
           class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i>
            <span>Items</span>
        </a>

        <a href="{{ route('item-categories.index') }}"
           class="nav-link {{ request()->routeIs('item-categories.*') ? 'active' : '' }}">
            <i class="bi bi-grid"></i>
            <span>Item Categories</span>
        </a>

        </div>

        {{-- 3. Warehouse Management --}}
        <a href="{{ route('warehouses.index') }}"
           class="nav-link {{ request()->routeIs('warehouses.*') ? 'active' : '' }}">
            <i class="bi bi-buildings"></i>
            <span>Warehouse Management</span>
         </a>

        {{-- 4. Stock Transactions --}}
        <a class="nav-link {{ $stockTransactionsOpen ? 'active' : '' }}"
            data-sidebar-toggle
            href="#stockTransactions"
            role="button"
            aria-expanded="{{ $stockTransactionsOpen ? 'true' : 'false' }}"
            aria-controls="stockTransactions">

            <i class="bi bi-arrow-left-right"></i>
            <span>Stock Transactions</span>
             <i class="bi bi-chevron-down nav-arrow {{ $stockTransactionsOpen ? 'rotated' : '' }}"></i>
            </a>

              <div class="collapse nav-submenu {{ $stockTransactionsOpen ? 'show' : '' }}"
              id="stockTransactions">

            <a href="{{ route('stock-in.create') }}"
               class="nav-link {{ request()->routeIs('stock-in.*') ? 'active' : '' }}">
               <i class="bi bi-box-arrow-in-down"></i>
                <span>Stock In</span>
             </a>

           <a href="{{ route('stock-out.create') }}"
           class="nav-link {{ request()->routeIs('stock-out.*') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-up"></i>
            <span>Stock Out</span>
           </a>

            <a href="{{ route('stock-transfers.create') }}"
               class="nav-link {{ request()->routeIs('stock-transfers.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-left-right"></i>
            <span>Stock Transfer</span>
            </a>

        </div>

        {{-- 5. Stock Reports --}}
        <a href="{{ route('stock-ledger.index') }}"
            class="nav-link {{ request()->routeIs('stock-ledger.*') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i>
            <span>Stock Reports</span>
         </a>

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

            // ---- Sidebar dropdowns (supports nested menus) ----
            document.querySelectorAll('.sidebar-nav [data-sidebar-toggle]').forEach(trigger => {

            trigger.addEventListener('click', (e) => {
             e.preventDefault();
             e.stopPropagation();

             const selector = trigger.getAttribute('href');
             const target = selector ? document.querySelector(selector) : null;

             if (!target) return;

             const isOpen = target.classList.contains('show');

            // Close only sibling submenus at the same level.
            // Do not close parent menus.
            const parentContainer = trigger.parentElement;

             Array.from(parentContainer.children).forEach(el => {
             if (
                el.classList.contains('nav-submenu') &&
                el !== target
                ) {
                el.classList.remove('show');

                const siblingTrigger = el.previousElementSibling;

                if (siblingTrigger) {
                    siblingTrigger.setAttribute('aria-expanded', 'false');
                    siblingTrigger.querySelector('.nav-arrow')
                        ?.classList.remove('rotated');
                }
                }
            });

        // Toggle selected submenu
        target.classList.toggle('show', !isOpen);

        trigger.setAttribute('aria-expanded', String(!isOpen));

        trigger.querySelector('.nav-arrow')
            ?.classList.toggle('rotated', !isOpen);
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