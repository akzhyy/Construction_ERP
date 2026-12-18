<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Client;

class Project extends Model
{
    protected $fillable = [
        'project_code',
        'project_name',
        'client_id',
        'site_location',
        'start_date',
        'expected_completion_date',
        'actual_completion_date',
        'progress_percentage',
        'status',
        'description',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}