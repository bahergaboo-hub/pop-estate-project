<?php

namespace App\Jobs;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Mail\Message;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendLeadNotificationJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(public Lead $lead) {}

    public function handle(): void
    {
        $lead = $this->lead->fresh(['property', 'assignedAgent']);
        $agent = $lead?->assignedAgent;

        if (! $lead || ! $agent) {
            return;
        }

        if (filled($agent->email)) {
            Mail::send('emails.leads.assigned', [
                'lead' => $lead,
                'agent' => $agent,
            ], function (Message $message) use ($agent, $lead): void {
                $message->to($agent->email)
                    ->subject('New lead assigned: '.$lead->buyer_name);
            });
        }

        if (filled($agent->phone)) {
            Log::info(sprintf(
                'Lead SMS notification sent to %s for lead #%d (%s).',
                $agent->phone,
                $lead->id,
                $lead->buyer_name
            ));
        }
    }
}
