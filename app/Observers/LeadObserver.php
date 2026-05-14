<?php

namespace App\Observers;

use App\Jobs\SendLeadNotificationJob;
use App\Models\Lead;

class LeadObserver
{
    public function created(Lead $lead): void
    {
        $this->dispatchNotificationWhenAssigned($lead);
    }

    public function updated(Lead $lead): void
    {
        if ($lead->wasChanged('assigned_agent_id')) {
            $this->dispatchNotificationWhenAssigned($lead);
        }
    }

    protected function dispatchNotificationWhenAssigned(Lead $lead): void
    {
        if (blank($lead->assigned_agent_id)) {
            return;
        }

        SendLeadNotificationJob::dispatch($lead->fresh(['property', 'assignedAgent']));
    }
}
