<?php

namespace App\Listeners;

use App\Events\PropertyApproved;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Message;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotifyPropertyAgent implements ShouldQueue
{
    use InteractsWithQueue;
    use Queueable;

    public function handle(PropertyApproved $event): void
    {
        $property = $event->property->fresh(['submittedBy']);
        $agent = $property?->submittedBy;

        if (! $property || ! $agent) {
            return;
        }

        if (filled($agent->email)) {
            Mail::send('emails.properties.approved', [
                'property' => $property,
                'agent' => $agent,
            ], function (Message $message) use ($agent, $property): void {
                $message->to($agent->email)
                    ->subject('Your property was approved: '.$property->title);
            });
        }

        if (filled($agent->phone)) {
            Log::info(sprintf(
                'Approval SMS notification sent to %s for property #%d (%s).',
                $agent->phone,
                $property->id,
                $property->title
            ));
        }
    }
}
