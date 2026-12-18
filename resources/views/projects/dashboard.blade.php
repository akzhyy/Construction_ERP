
@extends('layouts.app')

@section('title', 'Project Management · BuildPro ERP')
@section('page-title', 'Projects')
@section('page-subtitle', 'Monitor and manage your construction projects')

@section('content')

<div class="container-fluid">

    {{-- Page Heading --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Project Overview</h3>
            <p class="text-muted mb-0">
                Manage construction projects, teams, tasks and progress.
            </p>
        </div>

        {{-- Project registration route will be added later --}}
        <a href="#" class="btn-ghost">
            <i class="bi bi-plus-lg"></i>
            Add New Project
        </a>
    </div>

    {{-- Project Summary Cards --}}
    <div class="stat-grid">

        <div class="stat-card">
            <div class="stat-icon bg-indigo">
                <i class="bi bi-building"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Total Projects</span>
                <h3 class="stat-value">0</h3>
                <span class="stat-trend">All registered projects</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-emerald">
                <i class="bi bi-activity"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Ongoing Projects</span>
                <h3 class="stat-value">0</h3>
                <span class="stat-trend">Currently in progress</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-amber">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Completed Projects</span>
                <h3 class="stat-value">0</h3>
                <span class="stat-trend">Successfully completed</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-rose">
                <i class="bi bi-clock-history"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Delayed Projects</span>
                <h3 class="stat-value">0</h3>
                <span class="stat-trend">Past expected completion</span>
            </div>
        </div>

    </div>

    {{-- Main Dashboard Grid --}}
    <div class="dash-grid mb-4">

        {{-- Recent Projects --}}
        <div class="panel panel-lg">

            <div class="panel-head">
                <div>
                    <h3>Recent Projects</h3>
                    <p>Overview of recently registered projects</p>
                </div>

                <a href="#" class="btn-ghost">
                    View All
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="project-list">

                <div class="empty-row">
                    <i class="bi bi-folder2-open"></i>
                    <p>No projects registered yet.</p>
                    <small>Newly registered projects will appear here.</small>
                </div>

            </div>

        </div>

        {{-- Quick Actions --}}
        <div class="panel">

            <div class="panel-head">
                <div>
                    <h3>Quick Actions</h3>
                    <p>Frequently used project operations</p>
                </div>
            </div>

            <div class="quick-grid">

                <a href="#" class="quick-tile">
                    <i class="bi bi-plus-circle"></i>
                    <span>New Project</span>
                </a>

                <a href="#" class="quick-tile">
                    <i class="bi bi-geo-alt"></i>
                    <span>Construction Sites</span>
                </a>

                <a href="#" class="quick-tile">
                    <i class="bi bi-people"></i>
                    <span>Team Assignment</span>
                </a>

                <a href="#" class="quick-tile">
                    <i class="bi bi-list-check"></i>
                    <span>Task Management</span>
                </a>

            </div>

        </div>

    </div>

    {{-- Project Status and Recent Activity --}}
    <div class="dash-grid">

        {{-- Project Status Overview --}}
        <div class="panel panel-lg">

            <div class="panel-head">
                <div>
                    <h3>Project Status Overview</h3>
                    <p>Distribution of projects by their current status</p>
                </div>
            </div>

            <div class="project-list">

                <div class="project-row">
                    <div class="project-info">
                        <strong>Planning</strong>
                        <small>Projects under planning</small>
                    </div>
                    <span class="pill pill-info">0 Projects</span>
                </div>

                <div class="project-row">
                    <div class="project-info">
                        <strong>Ongoing</strong>
                        <small>Projects currently in progress</small>
                    </div>
                    <span class="pill pill-success">0 Projects</span>
                </div>

                <div class="project-row">
                    <div class="project-info">
                        <strong>Completed</strong>
                        <small>Projects successfully completed</small>
                    </div>
                    <span class="pill pill-success">0 Projects</span>
                </div>

                <div class="project-row">
                    <div class="project-info">
                        <strong>Delayed</strong>
                        <small>Projects exceeding expected dates</small>
                    </div>
                    <span class="pill pill-danger">0 Projects</span>
                </div>

            </div>

        </div>

        {{-- Recent Activity --}}
        <div class="panel">

            <div class="panel-head">
                <div>
                    <h3>Recent Activity</h3>
                    <p>Latest project-related activities</p>
                </div>
            </div>

            <ul class="activity-list">

                <li>
                    <span class="activity-dot bg-indigo"></span>
                    <div>
                        <strong>No recent activities</strong>
                        <p>Project activities will appear here.</p>
                        <small>Waiting for project records</small>
                    </div>
                </li>

            </ul>

        </div>

    </div>

</div>

@endsection
