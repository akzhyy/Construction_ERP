<?php

namespace App\Notifications;

use App\Models\ProjectMilestone;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MilestoneCompletedNotification extends Notification
{
    use Queueable;

    public function __construct(public ProjectMilestone $milestone) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'type'         => 'milestone_completed',
            'milestone_id' => $this->milestone->id,
            'project_id'   => $this->milestone->project_id,
            'title'        => 'Milestone completed: ' . $this->milestone->title,
            'message'      => 'Project "' . ($this->milestone->project->name ?? '') . '" — ' . $this->milestone->title . ' has been marked completed by ' . (auth()->user()->name ?? 'Site Manager') . '.',
            'url'          => route('projects.show', $this->milestone->project_id),
            'icon'         => 'bi-check-circle',
            'color'        => 'success',
        ];
    }
}