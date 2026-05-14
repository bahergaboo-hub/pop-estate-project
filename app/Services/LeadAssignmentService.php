<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\Property;
use App\Models\User;
use Illuminate\Support\Collection;

class LeadAssignmentService
{
    public function assign(Lead $lead): ?User
    {
        $lead->loadMissing('property');
        $property = $lead->property;

        if (! $property) {
            return null;
        }

        $agents = User::query()
            ->role('agent')
            ->where('is_active_agent', true)
            ->withCount([
                'assignedLeads as open_leads_count' => fn ($query) => $query->open(),
                'assignedLeads as total_leads_count' => fn ($query) => $query,
            ])
            ->get()
            ->filter(fn (User $agent) => $this->coversProperty($agent, $property))
            ->sort(function (User $left, User $right): int {
                return [$left->open_leads_count, $left->total_leads_count, $left->id]
                    <=> [$right->open_leads_count, $right->total_leads_count, $right->id];
            });

        /** @var User|null $agent */
        $agent = $agents->first();

        if (! $agent) {
            return null;
        }

        $lead->forceFill([
            'assigned_agent_id' => $agent->id,
            'stage' => Lead::STAGE_NEW,
            'follow_up_at' => $lead->follow_up_at ?? now()->addDay(),
        ])->save();

        return $agent;
    }

    public function coversProperty(User $agent, Property $property): bool
    {
        $areas = collect($agent->service_areas ?? [])
            ->filter()
            ->map(fn ($value) => mb_strtolower(trim((string) $value)))
            ->values();

        if ($areas->isEmpty()) {
            return true;
        }

        $propertyTokens = collect([
            $property->city,
            $property->state,
            $property->postal_code,
            $property->country,
        ])
            ->filter()
            ->map(fn ($value) => mb_strtolower(trim((string) $value)));

        return $areas->intersect($propertyTokens)->isNotEmpty();
    }

    /**
     * @return Collection<int, User>
     */
    public function rankedAgentsForProperty(Property $property): Collection
    {
        return User::query()
            ->role('agent')
            ->where('is_active_agent', true)
            ->withCount([
                'assignedLeads as open_leads_count' => fn ($query) => $query->open(),
                'assignedLeads as total_leads_count' => fn ($query) => $query,
            ])
            ->get()
            ->filter(fn (User $agent) => $this->coversProperty($agent, $property))
            ->sort(function (User $left, User $right): int {
                return [$left->open_leads_count, $left->total_leads_count, $left->id]
                    <=> [$right->open_leads_count, $right->total_leads_count, $right->id];
            })
            ->values();
    }
}
