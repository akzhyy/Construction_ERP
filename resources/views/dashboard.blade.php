@extends('layouts.app')

@section('title', 'Dashboard · BuildPro ERP')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Welcome back — here is your construction overview')

@section('content')

    {{-- KPI Cards --}}
    <section class="stat-grid">

        <div class="stat-card">
            <div class="stat-icon bg-indigo"><i class="bi bi-building"></i></div>
            <div class="stat-body">
                <span class="stat-label">Active Projects</span>
                <h2 class="stat-value">24</h2>
                <span class="stat-trend up"><i class="bi bi-arrow-up-right"></i> 12% vs last month</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-emerald"><i class="bi bi-people"></i></div>
            <div class="stat-body">
                <span class="stat-label">Total Clients</span>
                <h2 class="stat-value">138</h2>
                <span class="stat-trend up"><i class="bi bi-arrow-up-right"></i> 6% vs last month</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-amber"><i class="bi bi-currency-rupee"></i></div>
            <div class="stat-body">
                <span class="stat-label">Revenue (MTD)</span>
                <h2 class="stat-value">₹18.4L</h2>
                <span class="stat-trend up"><i class="bi bi-arrow-up-right"></i> 9.2% vs last month</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-rose"><i class="bi bi-exclamation-triangle"></i></div>
            <div class="stat-body">
                <span class="stat-label">Pending Approvals</span>
                <h2 class="stat-value">7</h2>
                <span class="stat-trend down"><i class="bi bi-arrow-down-right"></i> 2 vs last week</span>
            </div>
        </div>

    </section>

    {{-- Main grid --}}
    <section class="dash-grid">

        {{-- Project progress --}}
        <div class="panel panel-lg">
            <div class="panel-head">
                <div>
                    <h3>Project Progress</h3>
                    <p>Ongoing projects and completion status</p>
                </div>
                <a href="#" class="btn-ghost">View all <i class="bi bi-arrow-right"></i></a>
            </div>

            <div class="project-list">

                @php
                    $projects = [
                        ['name' => 'Skyline Residency', 'client' => 'Acme Builders', 'progress' => 78, 'status' => 'On Track'],
                        ['name' => 'Green Valley Villas', 'client' => 'Nova Estates', 'progress' => 54, 'status' => 'On Track'],
                        ['name' => 'Metro Bridge Phase 2', 'client' => 'City Council', 'progress' => 32, 'status' => 'Delayed'],
                        ['name' => 'Harbour Warehouse', 'client' => 'LogiCorp', 'progress' => 91, 'status' => 'On Track'],
                    ];
                @endphp

                @foreach ($projects as $p)
                    <div class="project-row">
                        <div class="project-info">
                            <strong>{{ $p['name'] }}</strong>
                            <small>{{ $p['client'] }}</small>
                        </div>
                        <div class="project-progress">
                            <div class="progress-track">
                                <div class="progress-fill {{ $p['status'] === 'Delayed' ? 'fill-rose' : '' }}"
                                     style="width: {{ $p['progress'] }}%"></div>
                            </div>
                            <span>{{ $p['progress'] }}%</span>
                        </div>
                        <span class="pill {{ $p['status'] === 'Delayed' ? 'pill-danger' : 'pill-success' }}">
                            {{ $p['status'] }}
                        </span>
                    </div>
                @endforeach

            </div>
        </div>

        {{-- Quick actions --}}
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h3>Quick Actions</h3>
                    <p>Shortcuts to common tasks</p>
                </div>
            </div>

            <div class="quick-grid">
                <a href="{{ route('client.index') }}" class="quick-tile">
                    <i class="bi bi-person-plus"></i>
                    <span>Add Client</span>
                </a>
                <a href="#" class="quick-tile">
                    <i class="bi bi-folder-plus"></i>
                    <span>New Project</span>
                </a>
                <a href="#" class="quick-tile">
                    <i class="bi bi-cart-plus"></i>
                    <span>Purchase Order</span>
                </a>
                <a href="#" class="quick-tile">
                    <i class="bi bi-receipt-cutoff"></i>
                    <span>Record Expense</span>
                </a>
            </div>
        </div>

        {{-- Recent activity --}}
        <div class="panel panel-lg">
            <div class="panel-head">
                <div>
                    <h3>Recent Activity</h3>
                    <p>Latest updates across the system</p>
                </div>
                <a href="#" class="btn-ghost">View all <i class="bi bi-arrow-right"></i></a>
            </div>

            <ul class="activity-list">
                <li>
                    <span class="activity-dot bg-emerald"></span>
                    <div>
                        <strong>New client added</strong>
                        <p>Acme Builders was created by Admin</p>
                        <small>2 minutes ago</small>
                    </div>
                </li>
                <li>
                    <span class="activity-dot bg-indigo"></span>
                    <div>
                        <strong>Project milestone completed</strong>
                        <p>Skyline Residency — Foundation phase</p>
                        <small>1 hour ago</small>
                    </div>
                </li>
                <li>
                    <span class="activity-dot bg-amber"></span>
                    <div>
                        <strong>Purchase order approved</strong>
                        <p>PO #1024 — Cement 500 bags</p>
                        <small>3 hours ago</small>
                    </div>
                </li>
                <li>
                    <span class="activity-dot bg-rose"></span>
                    <div>
                        <strong>Expense flagged</strong>
                        <p>Metro Bridge Phase 2 exceeded budget</p>
                        <small>Yesterday</small>
                    </div>
                </li>
            </ul>
        </div>

    </section>

@endsection

@push('scripts')
<script>
    // Mobile sidebar toggle
    const toggle   = document.getElementById('sidebarToggle');
    const sidebar  = document.getElementById('appSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');

    function closeSidebar() {
        sidebar?.classList.remove('is-open');
        backdrop?.classList.remove('is-open');
    }

    toggle?.addEventListener('click', () => {
        sidebar?.classList.toggle('is-open');
        backdrop?.classList.toggle('is-open');
    });
    backdrop?.addEventListener('click', closeSidebar);
</script>
@endpush