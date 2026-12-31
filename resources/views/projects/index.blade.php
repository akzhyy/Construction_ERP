@extends('layouts.app')

@section('title', 'Projects · BuildPro ERP')
@section('page-title', 'Project Management')
@section('page-subtitle', 'Manage all construction projects and assignments')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/projects.css') }}">
@endpush

@section('content')

<div class="projects-page">

    @if (session('success'))
        <div class="project-alert project-alert-success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    <section class="project-stats">
        <div class="project-stat-card">
            <div class="project-stat-icon project-icon-teal"><i class="bi bi-building"></i></div>
            <div>
                <span>Total Projects</span>
                <h2>{{ $stats['total'] }}</h2>
            </div>
        </div>

        <div class="project-stat-card">
            <div class="project-stat-icon project-icon-green"><i class="bi bi-play-circle"></i></div>
            <div>
                <span>In Progress</span>
                <h2>{{ $stats['in_progress'] }}</h2>
            </div>
        </div>

        <div class="project-stat-card">
            <div class="project-stat-icon project-icon-teal"><i class="bi bi-check-circle"></i></div>
            <div>
                <span>Completed</span>
                <h2>{{ $stats['completed'] }}</h2>
            </div>
        </div>

        <div class="project-stat-card">
            <div class="project-stat-icon project-icon-red"><i class="bi bi-pause-circle"></i></div>
            <div>
                <span>On Hold</span>
                <h2>{{ $stats['on_hold'] }}</h2>
            </div>
        </div>
    </section>

    <section class="project-panel">
        <div class="project-panel-header">
            <div>
                <h3>All Projects</h3>
                <p>{{ $projects->total() }} projects registered</p>
            </div>

            <button type="button"
                    class="project-add-btn"
                    data-bs-toggle="modal"
                    data-bs-target="#projectModal">
                <i class="bi bi-plus-lg"></i>
                Add Project
            </button>
        </div>

        <form method="GET" action="{{ route('projects.index') }}" class="project-toolbar">
            <div class="project-search-box">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search project, code, client, location...">
            </div>

            <select name="status" class="project-filter">
                <option value="">All Status</option>
                @foreach (['Planning','In Progress','On Hold','Completed','Cancelled'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                @endforeach
            </select>

            <button type="submit" class="project-filter-btn">
                <i class="bi bi-funnel"></i> Filter
            </button>

            @if (request()->hasAny(['search', 'status']))
                <a href="{{ route('projects.index') }}" class="project-reset-btn">Reset</a>
            @endif
        </form>

        <div class="project-table-wrap">
            <table class="project-table">
                <thead>
                    <tr>
                        <th>Project</th>
                        <th>Client</th>
                        <th>Manager</th>
                        <th>Location</th>
                        <th>Timeline</th>
                        <th>Estimated</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($projects as $project)
                        <tr>
                            <td>
                                <div class="project-name-cell">
                                    <div class="project-avatar">{{ strtoupper(substr($project->name, 0, 1)) }}</div>
                                    <div>
                                        <strong>{{ $project->name }}</strong>
                                        @if ($project->project_code)
                                            <small>{{ $project->project_code }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="project-contact-cell">
                                    <span><i class="bi bi-person"></i> {{ $project->client->name ?? '—' }}</span>
                                    @if ($project->client && $project->client->phone)
                                        <span><i class="bi bi-telephone"></i> {{ $project->client->phone }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $project->manager->name ?? '—' }}</td>
                            <td>{{ $project->site_location ?: '—' }}</td>
                            <td>
                                <div class="project-contact-cell">
                                    <span><i class="bi bi-calendar-event"></i> {{ $project->start_date?->format('d M Y') ?? '—' }}</span>
                                    <span><i class="bi bi-calendar-check"></i> {{ $project->end_date?->format('d M Y') ?? '—' }}</span>
                                </div>
                            </td>
                            <td>
                                @if ($project->estimated_cost)
                                    <strong>{{ number_format($project->estimated_cost, 2) }}</strong>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if (in_array($project->status, ['In Progress', 'Completed']))
                                    <span class="project-status status-active"><span></span> {{ $project->status }}</span>
                                @elseif ($project->status === 'Cancelled')
                                    <span class="project-status status-inactive"><span></span> {{ $project->status }}</span>
                                @else
                                    <span class="project-status status-pending"><span></span> {{ $project->status }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="project-actions">
                                    <a href="{{ route('projects.show', $project) }}" class="project-action-btn" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('projects.edit', $project) }}" class="project-action-btn" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('projects.destroy', $project) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this project?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="project-action-btn project-delete-btn" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="project-empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <h4>No projects found</h4>
                                    <p>Add a project or change your search filters.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($projects->hasPages())
            <div class="project-pagination">{{ $projects->links() }}</div>
        @endif
    </section>
</div>

{{-- Add Project Modal --}}
<div class="modal fade project-modal" id="projectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title"><i class="bi bi-building"></i> Add New Project</h5>
                    <p>Enter project details and assignments.</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="{{ route('projects.store') }}">
                @csrf
                <div class="modal-body">
                    @if ($errors->any())
                        <div class="project-validation-alert">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <div>
                                <strong>Please check the following:</strong>
                                <ul>
                                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    @include('projects._form', ['project' => null, 'clients' => $clients, 'managers' => $managers, 'nextCode' => $nextCode])
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    @if ($errors->any())
        const modalEl = document.getElementById('projectModal');
        if (modalEl && window.bootstrap) {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    @endif
});

function msAddRow(triggerEl) {
    const form = triggerEl.closest('form');
    const tbody = form.querySelector('[data-ms-table] tbody');
    const i = tbody.children.length;

    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" name="milestones[${i}][title]" class="project-input" placeholder="e.g. Foundation Complete"></td>
        <td><input type="number" step="0.01" min="0" max="100" name="milestones[${i}][percentage]" class="project-input" placeholder="20"></td>
        <td><input type="date" name="milestones[${i}][due_date]" class="project-input"></td>
        <td><input type="text" name="milestones[${i}][description]" class="project-input"></td>
        <td><button type="button" class="project-action-btn project-delete-btn" onclick="msRemoveRow(this)"><i class="bi bi-x-lg"></i></button></td>
    `;
    tbody.appendChild(tr);
}

function msRemoveRow(btn) {
    const tr = btn.closest('tr');
    const tbody = tr.parentElement;
    tr.remove();
    // re-index remaining rows
    Array.from(tbody.children).forEach((row, idx) => {
        row.querySelectorAll('input').forEach(inp => {
            inp.name = inp.name.replace(/milestones\[\d+\]/, `milestones[${idx}]`);
        });
    });
}
</script>
@endpush