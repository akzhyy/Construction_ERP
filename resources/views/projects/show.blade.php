@extends('layouts.app')

@section('title', 'Project · BuildPro ERP')
@section('page-title', 'Project Profile')
@section('page-subtitle', 'Complete project record and financial overview')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/projects.css') }}">
@endpush

@section('content')

<div class="projects-page">

    <div style="margin-bottom:16px; display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('projects.index') }}" class="project-cancel-btn">
            <i class="bi bi-arrow-left"></i> Back to Projects
        </a>

        @if (auth()->user()->isAdmin())
            <a href="{{ route('projects.edit', $project) }}" class="project-add-btn">
                <i class="bi bi-pencil"></i> Edit Project
            </a>
        @endif
    </div>

    <section class="project-panel">
        <div class="project-panel-header">
            <div>
                <h3>{{ $project->name }}</h3>
                <p>
                    {{ $project->project_code ?: '—' }}
                    · Client: {{ $project->client->name ?? '—' }}
                    · Status: {{ $project->status }}
                </p>
            </div>
        </div>

        <div class="project-form-section" style="border-bottom:1px solid var(--border-subtle);">
            <div class="project-section-heading">
                <span class="project-section-number">01</span>
                <div>
                    <h6>Project Details</h6>
                    <p>Basic project information</p>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="project-label">Project Code</label>
                    <div class="project-input" style="background:transparent;border:none;">{{ $project->project_code ?: '—' }}</div>
                </div>
                <div class="col-md-4">
                    <label class="project-label">Client</label>
                    <div class="project-input" style="background:transparent;border:none;">{{ $project->client->name ?? '—' }}</div>
                </div>
                <div class="col-md-4">
                    <label class="project-label">Project Manager</label>
                    <div class="project-input" style="background:transparent;border:none;">{{ $project->manager->name ?? '—' }}</div>
                </div>
                <div class="col-md-4">
                    <label class="project-label">Site Location</label>
                    <div class="project-input" style="background:transparent;border:none;">{{ $project->site_location ?: '—' }}</div>
                </div>
                <div class="col-md-4">
                    <label class="project-label">Budget</label>
                    <div class="project-input" style="background:transparent;border:none;">₹ {{ number_format($project->budget ?? 0, 2) }}</div>
                </div>
                <div class="col-md-4">
                    <label class="project-label">Timeline</label>
                    <div class="project-input" style="background:transparent;border:none;">
                        {{ $project->start_date?->format('d M Y') ?? '—' }}
                        →
                        {{ $project->end_date?->format('d M Y') ?? '—' }}
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="project-label">Status</label>
                    <div class="project-input" style="background:transparent;border:none;">{{ $project->status }}</div>
                </div>
                <div class="col-12">
                    <label class="project-label">Description</label>
                    <div class="project-input" style="background:transparent;border:none;">{{ $project->description ?: '—' }}</div>
                </div>
            </div>
        </div>

        {{-- MILESTONES --}}
        <div class="project-panel-header" style="border-top:0;">
            <div>
                <h3>Payment Milestones</h3>
                <p>
                    {{ $project->milestones->count() }} milestones
                    · Progress: <strong>{{ number_format($completedPercent, 2) }}%</strong>
                    / Total {{ number_format($totalPercent, 2) }}%
                </p>
            </div>

            @if (auth()->user()->isAdmin())
                <button type="button" class="project-add-btn" data-bs-toggle="modal" data-bs-target="#addMilestone">
                    <i class="bi bi-plus-lg"></i> Add Milestone
                </button>
            @endif
        </div>

        <div class="project-table-wrap">
            <table class="project-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th class="text-end">%</th>
                        <th class="text-end">Amount</th>
                        <th>Due</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($project->milestones as $m)
                        <tr>
                            <td>
                                <strong>{{ $m->title }}</strong>
                                @if ($m->description)
                                    <div style="font-size:.78rem;color:var(--text-muted);">{{ $m->description }}</div>
                                @endif
                            </td>
                            <td class="text-end">{{ number_format($m->percentage, 2) }}%</td>
                            <td class="text-end"><strong>₹ {{ number_format($m->amount, 2) }}</strong></td>
                            <td>{{ $m->due_date?->format('d M Y') ?? '—' }}</td>
                            <td>
                                @php
                                    $cls = match($m->status) {
                                        'Paid'       => 'status-active',
                                        'Invoiced'   => 'status-active',
                                        'Completed'  => 'status-pending',
                                        'Approved'   => 'status-active',
                                        'Overdue'    => 'status-inactive',
                                        default      => 'status-pending',
                                    };
                                @endphp
                                <span class="project-status {{ $cls }}"><span></span> {{ $m->status }}</span>
                            </td>
                            <td>
                                <div class="project-actions">

                                    @if (in_array($m->status, ['Pending','In Progress']) && (auth()->user()->isAdmin() || $project->project_manager_id === auth()->id()))
                                        <form method="POST" action="{{ route('milestones.complete', $m) }}" class="d-inline">
                                            @csrf
                                            <button class="project-action-btn" title="Mark Completed">
                                                <i class="bi bi-check2"></i>
                                            </button>
                                        </form>
                                    @endif

                                    @if ($m->status === 'Completed' && auth()->user()->isAdmin())
                                        <form method="POST" action="{{ route('milestones.approve-invoice', $m) }}" class="d-inline"
                                              onsubmit="return confirm('Approve and create invoice for this milestone?');">
                                            @csrf
                                            <button class="project-action-btn" title="Approve & Invoice">
                                                <i class="bi bi-receipt"></i>
                                            </button>
                                        </form>
                                    @endif

                                    @if (auth()->user()->isAdmin())
                                        <button type="button" class="project-action-btn" title="Edit"
                                                data-bs-toggle="modal" data-bs-target="#editMilestone{{ $m->id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <form method="POST" action="{{ route('milestones.destroy', $m) }}" class="d-inline"
                                              onsubmit="return confirm('Delete this milestone?');">
                                            @csrf @method('DELETE')
                                            <button class="project-action-btn project-delete-btn" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>

                        {{-- Edit Milestone modal --}}
                        @if (auth()->user()->isAdmin())
                            <div class="modal fade project-modal" id="editMilestone{{ $m->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <form method="POST" action="{{ route('milestones.update', $m) }}">
                                            @csrf @method('PUT')
                                            <div class="modal-header">
                                                <div>
                                                    <h5 class="modal-title"><i class="bi bi-pencil"></i> Edit Milestone</h5>
                                                    <p>Update milestone details</p>
                                                </div>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body" style="padding:20px 22px;">
                                                <div class="row g-3">
                                                    <div class="col-12">
                                                        <label class="project-label">Title <span>*</span></label>
                                                        <input type="text" name="title" class="project-input" value="{{ $m->title }}" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="project-label">% <span>*</span></label>
                                                        <input type="number" step="0.01" min="0" max="100" name="percentage" class="project-input" value="{{ $m->percentage }}" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="project-label">Due Date</label>
                                                        <input type="date" name="due_date" class="project-input" value="{{ $m->due_date?->format('Y-m-d') }}">
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="project-label">Description</label>
                                                        <textarea name="description" class="project-input" rows="2">{{ $m->description }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="project-form-footer">
                                                <button type="button" class="project-cancel-btn" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="project-save-btn"><i class="bi bi-check2-circle"></i> Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="project-empty-state">
                                    <i class="bi bi-list-check"></i>
                                    <h4>No milestones yet</h4>
                                    <p>
                                        @if (auth()->user()->isAdmin())
                                            Add the first milestone to start stage billing.
                                        @else
                                            Admin has not set milestones yet.
                                        @endif
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

{{-- Add Milestone Modal --}}
@if (auth()->user()->isAdmin())
<div class="modal fade project-modal" id="addMilestone" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('milestones.store', $project) }}">
                @csrf
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title"><i class="bi bi-list-check"></i> Add Milestone</h5>
                        <p>Enter milestone details and percentage</p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="padding:20px 22px;">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="project-label">Title <span>*</span></label>
                            <input type="text" name="title" class="project-input" placeholder="e.g. Foundation Complete" required>
                        </div>
                        <div class="col-md-6">
                            <label class="project-label">% of Budget <span>*</span></label>
                            <input type="number" step="0.01" min="0" max="100" name="percentage" class="project-input" placeholder="20" required>
                        </div>
                        <div class="col-md-6">
                            <label class="project-label">Due Date</label>
                            <input type="date" name="due_date" class="project-input">
                        </div>
                        <div class="col-12">
                            <label class="project-label">Description</label>
                            <textarea name="description" class="project-input" rows="2" placeholder="Notes..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="project-form-footer">
                    <button type="button" class="project-cancel-btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="project-save-btn"><i class="bi bi-check2-circle"></i> Save Milestone</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection