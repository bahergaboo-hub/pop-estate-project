<?php

namespace Tests\Unit;

use App\Jobs\SendLeadNotificationJob;
use App\Models\Lead;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LeadObserverTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_dispatches_a_queued_notification_when_a_lead_is_assigned(): void
    {
        Queue::fake();

        $agent = User::factory()->create();
        $property = Property::factory()->create();

        $lead = Lead::factory()->create([
            'property_id' => $property->id,
            'assigned_agent_id' => null,
        ]);

        $lead->forceFill(['assigned_agent_id' => $agent->id])->save();

        Queue::assertPushed(
            SendLeadNotificationJob::class,
            fn (SendLeadNotificationJob $job): bool => $job->lead->is($lead)
        );
    }
}
