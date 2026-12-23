<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // ---------- INDEX ----------
    public function index()
    {
        $projects = Project::with(['client', 'manager'])
            ->when(request('search'), function ($q, $search) {
                $q->where(function ($w) use ($search) {
                    $w->where('name', 'like', "%{$search}%")
                      ->orWhere('project_code', 'like', "%{$search}%")
                      ->orWhere('site_location', 'like', "%{$search}%")
                      ->orWhereHas('client', fn ($c) => $c->where('name', 'like', "%{$search}%"));
                });
            })
            ->when(request('status'), fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total'      => Project::count(),
            'in_progress'=> Project::where('status', 'In Progress')->count(),
            'completed'  => Project::where('status', 'Completed')->count(),
            'on_hold'    => Project::where('status', 'On Hold')->count(),
        ];

        $clients = Client::orderBy('name')->get();
        $managers = User::orderBy('name')->get();

        $nextCode = 'PRJ-' . str_pad((Project::max('id') ?? 0) + 1, 5, '0', STR_PAD_LEFT);

        return view('projects.index', compact('projects', 'stats', 'clients', 'managers', 'nextCode'));
    }

    // ---------- CREATE (redirect to index — modal used instead) ----------
    public function create()
    {
        return redirect()->route('projects.index');
    }

    // ---------- STORE ----------
    public function store(Request $request)
    {
        $data = $this->validateProject($request);

        Project::create($data);

        return redirect()->route('projects.index')
                         ->with('success', 'Project created successfully.');
    }

    // ---------- SHOW ----------
    public function show(Project $project)
    {
        $project->load(['client', 'manager']);
        return view('projects.show', compact('project'));
    }

    // ---------- EDIT ----------
    public function edit(Project $project)
    {
        $clients  = Client::orderBy('name')->get();
        $managers = User::orderBy('name')->get();
        return view('projects.edit', compact('project', 'clients', 'managers'));
    }

    // ---------- UPDATE ----------
    public function update(Request $request, Project $project)
    {
        $data = $this->validateProject($request, $project->id);
        $project->update($data);

        return redirect()->route('projects.show', $project)
                         ->with('success', 'Project updated successfully.');
    }

    // ---------- DESTROY ----------
    public function destroy(Project $project)
    {
        $project->delete();
        return back()->with('success', 'Project deleted.');
    }

    // ---------- VALIDATION ----------
    private function validateProject(Request $request, $ignoreId = null): array
    {
        $unique = 'unique:projects,project_code' . ($ignoreId ? ",{$ignoreId},id" : '');

        $request->validate([
            'name'               => 'required|string|max:255',
            'project_code'       => "nullable|string|max:50|{$unique}",
            'client_id'          => 'nullable|exists:clients,id',
            'project_manager_id' => 'nullable|exists:users,id',
            'start_date'         => 'nullable|date',
            'end_date'           => 'nullable|date|after_or_equal:start_date',
            'budget'             => 'nullable|numeric|min:0',
            'status'             => 'required|in:Planning,In Progress,On Hold,Completed,Cancelled',
            'description'        => 'nullable|string',
            'site_location'      => 'nullable|string|max:255',
        ]);

        return [
            'name'               => $request->name,
            'project_code'       => $request->project_code ?: null,
            'client_id'          => $request->client_id ?: null,
            'project_manager_id' => $request->project_manager_id ?: null,
            'start_date'         => $request->start_date ?: null,
            'end_date'           => $request->end_date ?: null,
            'budget'             => $request->budget ?: 0,
            'status'             => $request->status,
            'description'        => $request->description,
            'site_location'      => $request->site_location,
        ];
    }
}