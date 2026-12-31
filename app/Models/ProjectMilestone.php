<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectMilestone extends Model
{
    protected $fillable = [
        'project_id',
        'title',
        'description',
        'percentage',
        'amount',
        'due_date',
        'completed_at',
        'approved_at',
        'invoiced_at',
        'paid_at',
        'status',
        'notes',
        'created_by',
        'completed_by',
        'approved_by',
    ];

    protected $casts = [
        'due_date'     => 'date',
        'completed_at' => 'date',
        'approved_at'  => 'date',
        'invoiced_at'  => 'date',
        'paid_at'      => 'date',
        'percentage'   => 'decimal:2',
        'amount'       => 'decimal:2',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class, 'milestone_id');
    }
}