
@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Add New Project</h2>
        <p>Register a new construction project.</p>
    </div>

    <a href="{{ route('projects.dashboard') }}" class="btn btn-secondary">
        Back to Dashboard
    </a>
</div>

<div class="panel">
    <div class="panel-head">
        <h4>Project Information</h4>
    </div>

    <form action="{{ route('projects.store') }}" method="POST">       
    @csrf

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Project Name</label>
                <input type="text" name="project_name"
                    class="form-control"
                    placeholder="Enter project name" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Client</label>

                <select name="client_id" class="form-select" required>
                <option value="">Select Client</option>

                @foreach($clients as $client)
                <option value="{{ $client->id }}">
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
                    placeholder="Enter site location" required>
            </div>

            {{-- <div class="col-md-6">
                <label class="form-label">Project Manager</label>
                <select name="project_manager_id" class="form-select" required>
                    <option value="">Select Project Manager</option>
                </select>
            </div>--}}

            <div class="col-md-6">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date"
                    class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Expected Completion Date</label>
                <input type="date" name="expected_completion_date"
                    class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Progress (%)</label>
                <input type="number" name="progress"
                    class="form-control"
                    value="0" min="0" max="100" required>
            </div>

        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">
                Save Project
            </button>
        </div>
    </form>
</div>

@endsection
