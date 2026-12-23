@extends('layouts.app')

@section('title', 'Project Profile · BuildPro ERP')
@section('page-title', 'Project Profile')
@section('page-subtitle', 'Complete project record and information')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/supplier-show.css') }}?v=2">
@endpush

@section('content')

<div class="supplier-report-page">

    <div class="supplier-report-toolbar">
        <a href="{{ route('projects.index') }}" class="report-back-link">
            <i class="bi bi-arrow-left"></i>
            Back to Projects
        </a>

        <a href="{{ route('projects.edit', $project) }}" class="report-edit-button">
            <i class="bi bi-pencil-square"></i>
            Edit Project
        </a>
    </div>

    <div class="supplier-report">

        <div class="report-top">
            <div class="report-brand">
                <div class="report-brand-icon">
                    <i class="bi bi-buildings"></i>
                </div>
                <div>
                    <strong>BUILTPRO</strong>
                    <span>CONSTRUCTION ERP</span>
                </div>
            </div>

            <div class="report-heading">
                <span>PROJECT MANAGEMENT / PROJECTS</span>
                <h1>Project Profile</h1>
                <p>Project registration and assignment information</p>
            </div>

            <div class="report-reference">
                <span>PROJECT REFERENCE</span>
                <strong>{{ $project->project_code ?: 'PRJ-'.str_pad($project->id, 4, '0', STR_PAD_LEFT) }}</strong>
                <small>Created {{ $project->created_at?->format('d M Y') }}</small>
            </div>
        </div>

        <div class="report-identity">
            <div class="report-avatar">
                {{ strtoupper(substr($project->name, 0, 1)) }}
            </div>

            <div class="report-identity-info">
                <h2>{{ $project->name }}</h2>
                <p>{{ $project->site_location ?: 'No site location provided' }}</p>

                <div class="report-tags">
                    <span class="report-type">
                        <i class="bi bi-diagram-3"></i>
                        {{ $project->status }}
                    </span>

                    <span class="report-status {{ in_array($project->status, ['In Progress','Completed']) ? 'is-active' : 'is-inactive' }}">
                        <span class="status-dot"></span>
                        {{ $project->status === 'Completed' ? 'Completed Project' : $project->status }}
                    </span>
                </div>
            </div>

            <div class="report-identity-date">
                <span>LAST UPDATED</span>
                <strong>{{ $project->updated_at?->format('d M Y') }}</strong>
            </div>
        </div>

        <div class="report-content">

            <section class="report-section">
                <div class="report-section-heading">
                    <div class="report-section-number">01</div>
                    <div>
                        <h3>General Information</h3>
                        <p>Basic project identification</p>
                    </div>
                </div>

                <div class="report-fields">
                    <div class="report-field">
                        <span>Project Name</span>
                        <strong>{{ $project->name ?: '—' }}</strong>
                    </div>
                    <div class="report-field">
                        <span>Project Code</span>
                        <strong>{{ $project->project_code ?: '—' }}</strong>
                    </div>
                    <div class="report-field">
                        <span>Client</span>
                        <strong>{{ $project->client->name ?? '—' }}</strong>
                    </div>
                    <div class="report-field">
                        <span>Project Manager</span>
                        <strong>{{ $project->manager->name ?? '—' }}</strong>
                    </div>
                    <div class="report-field report-field-full">
                        <span>Site Location</span>
                        <strong>{{ $project->site_location ?: '—' }}</strong>
                    </div>
                </div>
            </section>

            <section class="report-section">
                <div class="report-section-heading">
                    <div class="report-section-number">02</div>
                    <div>
                        <h3>Timeline & Budget</h3>
                        <p>Schedule and financial information</p>
                    </div>
                </div>

                <div class="report-fields">
                    <div class="report-field">
                        <span>Start Date</span>
                        <strong>{{ $project->start_date?->format('d F Y') ?: '—' }}</strong>
                    </div>
                    <div class="report-field">
                        <span>End Date</span>
                        <strong>{{ $project->end_date?->format('d F Y') ?: '—' }}</strong>
                    </div>
                    <div class="report-field">
                        <span>Budget</span>
                        <strong>₹ {{ number_format($project->budget ?? 0, 2) }}</strong>
                    </div>
                    <div class="report-field">
                        <span>Status</span>
                        <strong>{{ $project->status ?: '—' }}</strong>
                    </div>
                </div>
            </section>

            <section class="report-section report-notes-section">
                <div class="report-section-heading">
                    <div class="report-section-number">03</div>
                    <div>
                        <h3>Project Description</h3>
                        <p>Additional notes and information</p>
                    </div>
                </div>

                <div class="report-notes">
                    {{ $project->description ?: 'No description has been recorded for this project.' }}
                </div>
            </section>

        </div>

        <div class="report-footer">
            <div>
                <strong>BUILTPRO ERP</strong>
                <span>Construction Management System</span>
            </div>
            <div class="report-footer-right">
                <span>RECORD ID</span>
                <strong>#{{ $project->id }}</strong>
            </div>
        </div>

    </div>
</div>

@endsection