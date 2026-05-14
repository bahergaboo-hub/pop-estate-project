<?php

namespace Tests\Unit;

use App\Models\Lead;
use App\Models\Property;
use App\Models\User;
use App\Services\LeadAssignmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class LeadAssignmentServiceTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_assigns_the_least_loaded_agent_covering_the_property_area(): void
    {
        Queue::fake();

        Permission::create(['name' => 'manage leads', 'guard_name' => 'web']);
        Role::create(['name' => 'agent', 'guard_name' => 'web']);

        $property = Property::factory()->create([
            'city' => 'Cairo',
            'latitude' => 30.0444,
            'longitude' => 31.2357,
        ]);

        $preferredAgent = User::factory()->agent(['Cairo'])->create();
        $preferredAgent->syncRoles('agent');

        $busyAgent = User::factory()->agent(['Cairo'])->create();
        $busyAgent->syncRoles('agent');

        Lead::factory()->count(3)->create([
            'property_id' => $property->id,
            'assigned_agent_id' => $busyAgent->id,
            'stage' => Lead::STAGE_NEW,
        ]);

        $lead = Lead::create([
            'property_id' => $property->id,
            'buyer_name' => 'Test Buyer',
            'buyer_email' => 'buyer@example.com',
            'stage' => Lead::STAGE_NEW,
        ]);

        $service = new LeadAssignmentService;
        $assignedAgent = $service->assign($lead);

        $this->assertNotNull($assignedAgent);
        $this->assertSame($preferredAgent->id, $assignedAgent->id);
        $this->assertSame($preferredAgent->id, $lead->fresh()->assigned_agent_id);
    }
}
