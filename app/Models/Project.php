<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Project extends Model
{
    protected $fillable = [
        'name',
        'project_name',
        'project_code',
        'client_id',
        'project_manager_id',
        'start_date',
        'end_date',
        'expected_completion_date',
        'budget',
        'budget',
        'estimated_cost',
        'estimated_materials',
        'estimated_notes',
        'status',
        'description',
        'site_location',
    ];

    protected $casts = [
        'start_date'               => 'date',
        'end_date'                 => 'date',
        'expected_completion_date' => 'date',
        'budget'                   => 'decimal:2',
        'estimated_cost'           => 'decimal:2',
        'estimated_materials'      => 'array',
    ];

    protected static function booted(): void
    {
        static::saving(function (Project $project) {
            if (Schema::hasColumn('projects', 'project_name')) {
                $project->project_name = $project->project_name ?: $project->name;
            }
            if (Schema::hasColumn('projects', 'expected_completion_date')) {
                $project->expected_completion_date = $project->expected_completion_date ?: $project->end_date;
            }
        });
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'project_manager_id');
    }

    public function milestones()
    {
        return $this->hasMany(ProjectMilestone::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'project_id');
    }
}