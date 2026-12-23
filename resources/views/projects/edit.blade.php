@extends('layouts.app')

@section('title', 'Edit Project · BuildPro ERP')
@section('page-title', 'Edit Project')
@section('page-subtitle', 'Update project information and assignments')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/projects.css') }}">
@endpush

@section('content')

<div class="projects-page">

    <div style="margin-bottom:16px;">
        <a href="{{ route('projects.show', $project) }}" class="project-cancel-btn">
            <i class="bi bi-arrow-left"></i>
            Back to Project Details
        </a>
    </div>

    <section class="project-panel">

        <div class="project-panel-header">
            <div>
                <h3>Edit Project</h3>
                <p>Update the information for {{ $project->name }}.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('projects.update', $project) }}">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="project-validation-alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>
                        <strong>Please correct the following errors:</strong>
                        <ul>
                            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @include('projects._form', [
                'project'  => $project,
                'clients'  => $clients,
                'managers' => $managers,
                'isEdit'   => true
            ])
        </form>

    </section>

</div>

@endsection