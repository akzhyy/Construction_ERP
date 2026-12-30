<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $projects = Project::with(['client', 'manager'])
            ->when(!$user->isAdmin(), fn ($q) => $q->where('project_manager_id', $user->id))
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
            'total'       => Project::when(!$user->isAdmin(), fn ($q) => $q->where('project_manager_id', $user->id))->count(),
            'in_progress' => Project::when(!$user->isAdmin(), fn ($q) => $q->where('project_manager_id', $user->id))->where('status', 'In Progress')->count(),
            'completed'   => Project::when(!$user->isAdmin(), fn ($q) => $q->where('project_manager_id', $user->id))->where('status', 'Completed')->count(),
            'on_hold'     => Project::when(!$user->isAdmin(), fn ($q) => $q->where('project_manager_id', $user->id))->where('status', 'On Hold')->count(),
        ];

        $clients  = Client::orderBy('name')->get();
        $managers = User::orderBy('name')->get();

        $nextCode = 'PRJ-' . str_pad((Project::max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT);

        return view('projects.index', compact('projects', 'stats', 'clients', 'managers', 'nextCode'));
    }

    public function create()
    {
        return redirect()->route('projects.index');
    }

    public function store(Request $request)
    {
        $data = $this->validateProject($request);

        DB::transaction(function () use ($data, $request) {
            $project = Project::create($data);

            foreach ($request->milestones ?? [] as $m) {
                if (empty($m['title'])) continue;

                $pct = (float) ($m['percentage'] ?? 0);

                $project->milestones()->create([
                    'title'       => $m['title'],
                    'description' => $m['description'] ?? null,
                    'percentage'  => $pct,
                    'amount'      => round(((float) $project->budget) * $pct / 100, 2),
                    'due_date'    => $m['due_date'] ?? null,
                    'status'      => 'Pending',
                    'created_by'  => auth()->id(),
                ]);
            }
        });

        return redirect()->route('projects.index')
                         ->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        $user = auth()->user();

        if (!$user->isAdmin() && $project->project_manager_id !== $user->id) {
            abort(403, 'You can only view your assigned projects.');
        }

        $project->load(['client', 'manager', 'milestones']);

        $totalPercent     = $project->milestones->sum('percentage');
        $completedPercent = $project->milestones
            ->whereIn('status', ['Completed','Approved','Invoiced','Paid'])
            ->sum('percentage');

        return view('projects.show', compact('project', 'totalPercent', 'completedPercent'));
    }

    public function edit(Project $project)
    {
        $user = auth()->user();

        if (!$user->isAdmin()) {
            abort(403, 'Only admins can edit projects.');
        }

        $project->load(['client', 'manager', 'milestones']);

        $clients  = Client::orderBy('name')->get();
        $managers = User::orderBy('name')->get();

        return view('projects.edit', compact('project', 'clients', 'managers'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $this->validateProject($request, $project->id);

        DB::transaction(function () use ($data, $request, $project) {
            $project->update($data);

            if ($request->has('milestones')) {
                $project->milestones()->delete();

                foreach ($request->milestones ?? [] as $m) {
                    if (empty($m['title'])) continue;

                    $pct = (float) ($m['percentage'] ?? 0);

                    $project->milestones()->create([
                        'title'       => $m['title'],
                        'description' => $m['description'] ?? null,
                        'percentage'  => $pct,
                        'amount'      => round(((float) $project->budget) * $pct / 100, 2),
                        'due_date'    => $m['due_date'] ?? null,
                        'status'      => 'Pending',
                        'created_by'  => auth()->id(),
                    ]);
                }
            }
        });

        return redirect()->route('projects.show', $project)
                         ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $project->delete();
        return back()->with('success', 'Project deleted.');
    }

    

    //Validation 
    private function validateProject(Request $request, $ignoreId = null): array
{
    $unique = 'unique:projects,project_code' . ($ignoreId ? ",{$ignoreId},id" : '');


    // Allow commas and currency symbols in amount fields, strip them before validation
foreach (['budget', 'estimated_cost'] as $field) {
    if ($request->filled($field)) {
        // Remove currency symbols/text, commas, and spaces
        $clean = preg_replace('/[^0-9.\-]/', '', (string) $request->input($field));
        $request->merge([$field => $clean]);
    }
}

// Also clean unit_cost inside estimate_items
if ($request->has('estimate_items') && is_array($request->input('estimate_items'))) {
    $items = $request->input('estimate_items');
    foreach ($items as $k => $row) {
        if (isset($row['unit_cost'])) {
            $items[$k]['unit_cost'] = preg_replace('/[^0-9.\-]/', '', (string) $row['unit_cost']);
        }
        if (isset($row['quantity'])) {
            $items[$k]['quantity'] = preg_replace('/[^0-9.\-]/', '', (string) $row['quantity']);
        }
    }
}
}}