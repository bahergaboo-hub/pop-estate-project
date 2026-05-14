<?php

namespace Tests\Feature;

use App\Filament\Resources\Properties\PropertyResource;
use App\Models\Property;
use App\Models\User;
use App\Policies\PropertyPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class BrokerFilamentScopeTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function admins_can_query_all_properties_in_filament(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $broker = User::factory()->create(['role' => User::ROLE_BROKER]);
        $otherBroker = User::factory()->create(['role' => User::ROLE_BROKER]);

        Property::factory()->create(['submitted_by_id' => $broker->id]);
        Property::factory()->create(['submitted_by_id' => $otherBroker->id]);

        $this->actingAs($admin);

        $this->assertSame(2, PropertyResource::getEloquentQuery()->count());
    }

    #[Test]
    public function brokers_only_query_their_own_properties_in_filament(): void
    {
        $broker = User::factory()->create(['role' => User::ROLE_BROKER]);
        $otherBroker = User::factory()->create(['role' => User::ROLE_BROKER]);
        $ownedProperty = Property::factory()->create(['submitted_by_id' => $broker->id]);

        Property::factory()->create(['submitted_by_id' => $otherBroker->id]);

        $this->actingAs($broker);

        $this->assertSame(
            [$ownedProperty->id],
            PropertyResource::getEloquentQuery()->pluck('id')->all()
        );
    }

    #[Test]
    public function property_policy_allows_brokers_to_modify_only_their_own_properties(): void
    {
        $policy = new PropertyPolicy;
        $broker = User::factory()->create(['role' => User::ROLE_BROKER]);
        $otherBroker = User::factory()->create(['role' => User::ROLE_BROKER]);
        $ownedProperty = Property::factory()->create(['submitted_by_id' => $broker->id]);
        $otherProperty = Property::factory()->create(['submitted_by_id' => $otherBroker->id]);

        $this->assertTrue($policy->update($broker, $ownedProperty));
        $this->assertTrue($policy->delete($broker, $ownedProperty));
        $this->assertFalse($policy->update($broker, $otherProperty));
        $this->assertFalse($policy->delete($broker, $otherProperty));
    }
}
