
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
        <a href="{{ route('projects.create') }}" class="btn-ghost">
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
                <h3 class="stat-value">{{ $totalProjects }}</h3>
                <span class="stat-trend">All registered projects</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-emerald">
                <i class="bi bi-activity"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Ongoing Projects</span>
                <h3 class="stat-value">{{ $ongoingProjects }}</h3>
                <span class="stat-trend">Currently in progress</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-amber">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Completed Projects</span>
                <h3 class="stat-value">{{ $completedProjects }}</h3>
                <span class="stat-trend">Successfully completed</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-rose">
                <i class="bi bi-clock-history"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Delayed Projects</span>
                <h3 class="stat-value">{{ $delayedProjects }}</h3>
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

        @forelse($projects->take(5) as $project)

            <div class="project-row">

                <div class="project-info">
                    <strong>{{ $project->project_name }}</strong>

                    <small>
                        {{ $project->project_code }} |
                        {{ $project->client->name ?? 'No Client' }}
                    </small>

                    <small>
                        Location: {{ $project->site_location }}
                    </small>

                    <small>
                        Start: {{ $project->start_date }}
                        | Expected: {{ $project->expected_completion_date }}
                    </small>

                    <div class="progress mt-2" style="height: 7px;">
                        <div class="progress-bar"
                             role="progressbar"
                             style="width: {{ $project->progress_percentage }}%">
                        </div>
                    </div>

                    <small>
                        {{ $project->progress_percentage }}% Completed
                    </small>
                </div>
                <div class="d-flex flex-column align-items-end gap-2">
                
                <span class="pill pill-info">
                    {{ $project->status }}
                </span>
                <div class="d-flex gap-2">
                    <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-pencil"></i>
                        Edit
                    </a>
                    <form action="{{ route('projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this project?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i>
                            Delete
                        </button>
                    </form> 
                </div>
            </div>

        @empty

            <div class="empty-row">
                <i class="bi bi-folder2-open"></i>
                <p>No projects registered yet.</p>
                <small>Newly registered projects will appear here.</small>
            </div>

        @endforelse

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

            @forelse($projects->take(5) as $project)

                <div class="project-row">
                    <div class="project-info">
                    <strong>{{ $project->project_name }}</strong>

                    <small>
                    {{ $project->project_code }} |
                    {{ $project->client->name ?? 'No Client' }}
                    </small>

                    <small>
                    Location: {{ $project->site_location }}
                    </small>

                    <small>
                      Start:
                      {{ \Carbon\Carbon::parse($project->start_date)->format('d-m-Y') }}
                      |
                      Expected Completion:
                      {{ \Carbon\Carbon::parse($project->expected_completion_date)->format('d-m-Y') }}
                    </small>

                    <div class="progress mt-2" style="height: 7px;">
                        <div class="progress-bar"
                         role="progressbar"
                         style="width: {{ $project->progress_percentage }}%">
                        </div>
                    </div>

                    <small>{{ $project->progress_percentage }}% Completed</small>
                </div>

                    <span class="pill
                      {{ $project->status == 'Completed' ? 'pill-success' :
                      ($project->status == 'Planning' ? 'pill-info' : 'pill-warning') }}">
                      {{ $project->status }}
                    </span>
                </div>

            @empty

                <div class="empty-row">
                <i class="bi bi-folder2-open"></i>
                <p>No projects registered yet.</p>
                <small>Newly registered projects will appear here.</small>
            </div>

        @endforelse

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
