<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    /**
     * Display the Project Management Dashboard.
     */
    public function index()
    {
        $projects = Project::with('client')
        ->latest()
        ->get();

        $totalProjects = $projects->count();

        $ongoingProjects = $projects->where('status', 'Ongoing')->count();

        $completedProjects = $projects->where('status', 'Completed')->count();

        $delayedProjects = $projects->filter(function ($project) {
          return $project->status !== 'Completed'
            && $project->expected_completion_date < now()->toDateString();
        })->count();

        $planningProjects = $projects->where('status', 'Planning')->count();

        return view('projects.dashboard', compact(
        'projects',
        'totalProjects',
        'ongoingProjects',
        'completedProjects',
        'delayedProjects',
        'planningProjects'
        ));
    }

    /**
     * Display the Project Registration Form.
     */
    public function create()
    {
        $clients = Client::orderBy('name')->get();

        return view('projects.create', compact('clients'));
    }

    /**
     * Save a new project.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_name' => 'required|string|max:150',
            'client_id' => 'required|exists:clients,id',
            'site_location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'expected_completion_date' => 'required|date|after_or_equal:start_date',
            'progress' => 'required|numeric|min:0|max:100',
        ]);

        // Generate a unique Project ID
        do {
            $projectCode = 'PRJ-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (Project::where('project_code', $projectCode)->exists());

        // Save project details
        Project::create([
            'project_code' => $projectCode,
            'project_name' => $validated['project_name'],
            'client_id' => $validated['client_id'],
            'site_location' => $validated['site_location'],
            'start_date' => $validated['start_date'],
            'expected_completion_date' => $validated['expected_completion_date'],
            'progress_percentage' => $validated['progress'],
            'status' => 'Planning',
        ]);

        return redirect()
            ->route('projects.dashboard')
            ->with('success', 'Project created successfully!');
    }
    /**
    * Display the Edit Project Form.
    */
    public function edit(Project $project)
    {
        $clients = Client::orderBy('name')->get();

       return view('projects.edit', compact('project', 'clients'));
    }

    /**
    * Update an existing project.
    */
    public function update(Request $request, Project $project)
    {
       $validated = $request->validate([
        'project_name' => 'required|string|max:150',
        'client_id' => 'required|exists:clients,id',
        'site_location' => 'required|string|max:255',
        'start_date' => 'required|date',
        'expected_completion_date' => 'required|date|after_or_equal:start_date',
        'progress' => 'required|numeric|min:0|max:100',
        ]);

       $project->update([
        'project_name' => $validated['project_name'],
        'client_id' => $validated['client_id'],
        'site_location' => $validated['site_location'],
        'start_date' => $validated['start_date'],
        'expected_completion_date' => $validated['expected_completion_date'],
        'progress_percentage' => $validated['progress'],
        ]);

       return redirect()
        ->route('projects.dashboard')
        ->with('success', 'Project updated successfully!');
    }
    /**
    * Delete an existing project.
     */
    public function destroy(Project $project)
    {
       $project->delete();

       return redirect()
        ->route('projects.dashboard')
        ->with('success', 'Project deleted successfully!');
    }
}
