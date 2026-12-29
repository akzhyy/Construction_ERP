<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Project;
use App\Models\ProjectMilestone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Notifications\MilestoneCompletedNotification;


class MilestoneController extends Controller
{
    public function store(Request $request, Project $project)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'percentage'  => 'required|numeric|min:0|max:100',
            'due_date'    => 'nullable|date',
        ]);

        $amount = round(((float) $project->budget) * ((float) $data['percentage']) / 100, 2);

        $project->milestones()->create([
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'percentage'  => $data['percentage'],
            'amount'      => $amount,
            'due_date'    => $data['due_date'] ?? null,
            'status'      => 'Pending',
            'created_by'  => auth()->id(),
        ]);

        return back()->with('success', 'Milestone added.');
    }

    public function update(Request $request, ProjectMilestone $milestone)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'percentage'  => 'required|numeric|min:0|max:100',
            'due_date'    => 'nullable|date',
        ]);

        $amount = round(((float) $milestone->project->budget) * ((float) $data['percentage']) / 100, 2);

        $milestone->update([
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'percentage'  => $data['percentage'],
            'amount'      => $amount,
            'due_date'    => $data['due_date'] ?? null,
        ]);

        return back()->with('success', 'Milestone updated.');
    }

    public function destroy(ProjectMilestone $milestone)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $milestone->delete();
        return back()->with('success', 'Milestone removed.');
    }

    public function markComplete(Request $request, ProjectMilestone $milestone)
    {
        $user = auth()->user();

        // Admin can complete any; Site manager only their own project
        if (!$user->isAdmin() && $milestone->project->project_manager_id !== $user->id) {
            abort(403, 'Only the assigned manager or admin can complete this milestone.');
        }

        $milestone->update([
            'status'       => 'Completed',
            'completed_at' => now()->toDateString(),
            'completed_by' => $user->id,
            'notes'        => $request->input('notes', $milestone->notes),
        ]);

        return back()->with('success', 'Milestone marked completed.');
    }

    public function approveAndInvoice(ProjectMilestone $milestone)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        if ($milestone->status !== 'Completed') {
            return back()->with('error', 'Only completed milestones can be invoiced.');
        }

        DB::transaction(function () use ($milestone) {
            $project  = $milestone->project;
            $clientId = $project->client_id;

            $seq = Invoice::where('project_id', $project->id)->count() + 1;
            $prefix = strtoupper(substr($project->project_code ?: 'PRJ', 0, 4));
            $invNo = $prefix . '-INV-' . str_pad($seq, 3, '0', STR_PAD_LEFT);

            $invoice = Invoice::create([
                'invoice_number' => $invNo,
                'client_id'      => $clientId,
                'project_id'     => $project->id,
                'milestone_id'   => $milestone->id,
                'invoice_date'   => now()->toDateString(),
                'due_date'       => $milestone->due_date?->toDateString() ?? now()->addDays(15)->toDateString(),
                'subtotal'       => $milestone->amount,
                'discount'       => 0,
                'tax_rate'       => 0,
                'tax_amount'     => 0,
                'amount'         => $milestone->amount,
                'paid_amount'    => 0,
                'status'         => 'Pending',
                'notes'          => 'Auto-generated for milestone: ' . $milestone->title,
            ]);

            $invoice->items()->create([
                'item_name'   => $milestone->title,
                'description' => $milestone->description,
                'quantity'    => 1,
                'unit_price'  => $milestone->amount,
                'total'       => $milestone->amount,
            ]);

            $milestone->update([
                'status'      => 'Invoiced',
                'approved_at' => now()->toDateString(),
                'approved_by' => auth()->id(),
                'invoiced_at' => now()->toDateString(),
            ]);
        });

        $admins = \App\Models\User::where('role', 'admin')->orWhereNull('role')->get();
foreach ($admins as $admin) {
    $admin->notify(new \App\Notifications\MilestoneCompletedNotification($milestone));
}

        return back()->with('success', 'Milestone approved and invoice created.');
    }
}