
@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Edit Project</h2>
        <p>Update the construction project details.</p>
    </div>

    <a href="{{ route('projects.dashboard') }}" class="btn btn-secondary">
        Back to Dashboard
    </a>
</div>

<div class="panel">
    <div class="panel-head">
        <h4>Project Information</h4>
    </div>

    <form action="{{ route('projects.update', $project->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Project ID</label>
                <input type="text" class="form-control"
                    value="{{ $project->project_code }}" readonly>
            </div>

            <div class="col-md-6">
                <label class="form-label">Project Name</label>
                <input type="text" name="project_name"
                    class="form-control"
                    value="{{ old('project_name', $project->project_name) }}"
                    required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Client</label>
                <select name="client_id" class="form-select" required>
                    <option value="">Select Client</option>

                    @foreach($clients as $client)
                        <option value="{{ $client->id }}"
                            {{ old('client_id', $project->client_id) == $client->id ? 'selected' : '' }}>
                            {{ $client->name }}
                            @if($client->company_name)
                                - {{ $client->company_name }}
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Site Location</label>
                <input type="text" name="site_location"
                    class="form-control"
                    value="{{ old('site_location', $project->site_location) }}"
                    required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date"
                    class="form-control"
                    value="{{ old('start_date', $project->start_date) }}"
                    required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Expected Completion Date</label>
                <input type="date" name="expected_completion_date"
                    class="form-control"
                    value="{{ old('expected_completion_date', $project->expected_completion_date) }}"
                    required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Progress (%)</label>
                <input type="number" name="progress"
                    class="form-control"
                    value="{{ old('progress', $project->progress_percentage) }}"
                    min="0" max="100" required>
            </div>

        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">
                Update Project
            </button>
        </div>
    </form>
</div>

@endsection
