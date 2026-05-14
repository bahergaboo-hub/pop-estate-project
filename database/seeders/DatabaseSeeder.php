<?php

namespace Database\Seeders;

use App\Models\Lead;
use App\Models\LeadTask;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $demoDate = now();

        $permissions = [
            'manage properties',
            'approve listings',
            'manage leads',
            'view analytics',
            'manage users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $brokerRole = Role::firstOrCreate(['name' => 'broker', 'guard_name' => 'web']);
        $agentRole = Role::firstOrCreate(['name' => 'agent', 'guard_name' => 'web']);
        $buyerRole = Role::firstOrCreate(['name' => 'buyer', 'guard_name' => 'web']);

        $adminRole->syncPermissions($permissions);
        $brokerRole->syncPermissions([
            'manage properties',
        ]);
        $agentRole->syncPermissions([
            'manage properties',
            'manage leads',
            'view analytics',
        ]);
        $buyerRole->syncPermissions([]);

        Artisan::call('cache:clear');

        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@propestate.test',
            'role' => User::ROLE_ADMIN,
            'phone' => '01000000001',
            'is_active_agent' => false,
        ]);
        $admin->syncRoles('admin');

        $agent = User::factory()
            ->agent(['Cairo', 'Giza', 'Maadi', 'New Cairo', 'Tenth of Ramadan City', 'Sharqia'])
            ->create([
                'name' => 'Agent One',
                'email' => 'agent@propestate.test',
                'phone' => '01000000002',
            ]);
        $agent->syncRoles('agent');

        $broker = User::factory()
            ->agent(['Tenth of Ramadan City', 'Sharqia', 'New Cairo'])
            ->create([
                'name' => 'Broker User',
                'email' => 'broker@propestate.test',
                'role' => User::ROLE_BROKER,
                'phone' => '01000000004',
            ]);
        $broker->syncRoles('broker');

        $buyer = User::factory()->buyer()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '01000000003',
        ]);
        $buyer->syncRoles('buyer');

        $zamalekApartment = Property::create([
            'submitted_by_id' => $agent->id,
            'approved_by_id' => $admin->id,
            'title' => 'Zamalek Nile View Apartment',
            'slug' => 'zamalek-nile-view-apartment',
            'description' => 'Bright apartment with Nile views, a private balcony, and a premium finish in one of Cairo\'s most desirable neighborhoods.',
            'property_type' => 'apartment',
            'status' => Property::STATUS_APPROVED,
            'price' => 4800000,
            'bedrooms' => 3,
            'bathrooms' => 2.0,
            'area_sqft' => 2250,
            'address' => '12 Abdel Aziz El Saud Street',
            'city' => 'Cairo',
            'state' => 'Cairo Governorate',
            'postal_code' => '11211',
            'country' => 'Egypt',
            'latitude' => 30.0615000,
            'longitude' => 31.2234000,
            'amenities' => ['balcony', 'gym', 'security'],
            'virtual_tour_url' => 'https://example.com/tours/zamalek-apartment',
            'floor_plan_url' => 'https://example.com/floor-plans/zamalek-apartment',
            'featured' => true,
            'listed_at' => $demoDate->copy()->subDays(14),
            'approved_at' => $demoDate->copy()->subDays(14),
            'rejected_at' => null,
            'rejection_note' => null,
        ]);

        $maadiVilla = Property::create([
            'submitted_by_id' => $agent->id,
            'approved_by_id' => $admin->id,
            'title' => 'Maadi Garden Villa',
            'slug' => 'maadi-garden-villa',
            'description' => 'Standalone villa with a landscaped garden, private parking, and generous family living spaces.',
            'property_type' => 'villa',
            'status' => Property::STATUS_APPROVED,
            'price' => 9250000,
            'bedrooms' => 5,
            'bathrooms' => 4.0,
            'area_sqft' => 4100,
            'address' => '8 Road 20',
            'city' => 'Maadi',
            'state' => 'Cairo Governorate',
            'postal_code' => '11742',
            'country' => 'Egypt',
            'latitude' => 29.9599000,
            'longitude' => 31.2564000,
            'amenities' => ['garden', 'parking', 'security', 'pool'],
            'virtual_tour_url' => 'https://example.com/tours/maadi-villa',
            'floor_plan_url' => 'https://example.com/floor-plans/maadi-villa',
            'featured' => false,
            'listed_at' => $demoDate->copy()->subDays(10),
            'approved_at' => $demoDate->copy()->subDays(10),
            'rejected_at' => null,
            'rejection_note' => null,
        ]);

        $newCairoTownhouse = Property::create([
            'submitted_by_id' => $agent->id,
            'approved_by_id' => $admin->id,
            'title' => 'New Cairo Family Townhouse',
            'slug' => 'new-cairo-family-townhouse',
            'description' => 'Modern townhouse in a gated compound with family-friendly amenities and easy access to main roads.',
            'property_type' => 'townhouse',
            'status' => Property::STATUS_APPROVED,
            'price' => 6150000,
            'bedrooms' => 4,
            'bathrooms' => 3.0,
            'area_sqft' => 3100,
            'address' => '6th Settlement, Compound Avenue',
            'city' => 'New Cairo',
            'state' => 'Cairo Governorate',
            'postal_code' => '11835',
            'country' => 'Egypt',
            'latitude' => 30.0217000,
            'longitude' => 31.4931000,
            'amenities' => ['security', 'parking', 'garden'],
            'virtual_tour_url' => 'https://example.com/tours/new-cairo-townhouse',
            'floor_plan_url' => 'https://example.com/floor-plans/new-cairo-townhouse',
            'featured' => true,
            'listed_at' => $demoDate->copy()->subDays(7),
            'approved_at' => $demoDate->copy()->subDays(7),
            'rejected_at' => null,
            'rejection_note' => null,
        ]);

        $tenthRamadanOffice = Property::create([
            'submitted_by_id' => $broker->id,
            'approved_by_id' => $admin->id,
            'title' => 'Tenth of Ramadan Business Office Suite',
            'slug' => 'tenth-of-ramadan-business-office-suite',
            'description' => 'Flexible office suite near Tenth of Ramadan City industrial zones, with elevator access, parking, and quick logistics routes.',
            'property_type' => 'office',
            'status' => Property::STATUS_APPROVED,
            'price' => 3400000,
            'bedrooms' => null,
            'bathrooms' => 2.0,
            'area_sqft' => 1850,
            'address' => 'Industrial Zone Road 4',
            'city' => 'Tenth of Ramadan City',
            'state' => 'Sharqia Governorate',
            'postal_code' => '44629',
            'country' => 'Egypt',
            'latitude' => 30.3121000,
            'longitude' => 31.7511000,
            'amenities' => ['parking', 'elevator', 'security'],
            'virtual_tour_url' => 'https://example.com/tours/tenth-ramadan-office',
            'floor_plan_url' => 'https://example.com/floor-plans/tenth-ramadan-office',
            'featured' => false,
            'listed_at' => $demoDate->copy()->subDays(3),
            'approved_at' => $demoDate->copy()->subDays(3),
            'rejected_at' => null,
            'rejection_note' => null,
        ]);

        $heliopolisApartment = Property::create([
            'submitted_by_id' => $broker->id,
            'approved_by_id' => null,
            'title' => 'Heliopolis Boutique Apartment',
            'slug' => 'heliopolis-boutique-apartment',
            'description' => 'Stylish apartment awaiting admin review with a practical layout and strong rental potential.',
            'property_type' => 'apartment',
            'status' => Property::STATUS_PENDING,
            'price' => 2950000,
            'bedrooms' => 2,
            'bathrooms' => 2.0,
            'area_sqft' => 1450,
            'address' => '21 Korba Avenue',
            'city' => 'Heliopolis',
            'state' => 'Cairo Governorate',
            'postal_code' => '11341',
            'country' => 'Egypt',
            'latitude' => 30.1009000,
            'longitude' => 31.3262000,
            'amenities' => ['balcony', 'parking'],
            'virtual_tour_url' => null,
            'floor_plan_url' => null,
            'featured' => false,
            'listed_at' => null,
            'approved_at' => null,
            'rejected_at' => null,
            'rejection_note' => null,
        ]);

        $sheikhZayedPenthouse = Property::create([
            'submitted_by_id' => $agent->id,
            'approved_by_id' => null,
            'title' => 'Sheikh Zayed Penthouse Launch',
            'slug' => 'sheikh-zayed-penthouse-launch',
            'description' => 'Premium penthouse submission with skyline views, currently pending admin approval.',
            'property_type' => 'penthouse',
            'status' => Property::STATUS_PENDING,
            'price' => 7200000,
            'bedrooms' => 4,
            'bathrooms' => 3.0,
            'area_sqft' => 2800,
            'address' => 'District 7, Westown',
            'city' => 'Sheikh Zayed',
            'state' => 'Giza Governorate',
            'postal_code' => '12588',
            'country' => 'Egypt',
            'latitude' => 30.0291000,
            'longitude' => 31.0085000,
            'amenities' => ['balcony', 'security', 'parking'],
            'virtual_tour_url' => null,
            'floor_plan_url' => null,
            'featured' => true,
            'listed_at' => null,
            'approved_at' => null,
            'rejected_at' => null,
            'rejection_note' => null,
        ]);

        collect([
            $zamalekApartment,
            $maadiVilla,
            $newCairoTownhouse,
            $tenthRamadanOffice,
            $heliopolisApartment,
            $sheikhZayedPenthouse,
        ])->each(function (Property $property) use ($demoDate): void {
            $property->forceFill([
                'searchable_text' => $property->buildSearchableText(),
                'search_indexed_at' => $property->isApproved() ? $demoDate : null,
            ])->saveQuietly();
        });

        $leadOne = Lead::create([
            'property_id' => $zamalekApartment->id,
            'buyer_name' => 'Sara Hassan',
            'buyer_email' => 'sara.hassan@example.com',
            'buyer_phone' => '01011122334',
            'assigned_agent_id' => $agent->id,
            'stage' => Lead::STAGE_NEW,
            'budget_min' => 4000000,
            'budget_max' => 5500000,
            'follow_up_at' => $demoDate->copy()->addDay(),
            'notes' => 'Interested in the Nile view and wants a weekend viewing.',
            'source' => 'website',
        ]);

        $leadTwo = Lead::create([
            'property_id' => $maadiVilla->id,
            'buyer_name' => 'Omar Nabil',
            'buyer_email' => 'omar.nabil@example.com',
            'buyer_phone' => '01012223344',
            'assigned_agent_id' => $agent->id,
            'stage' => Lead::STAGE_CONTACTED,
            'budget_min' => 8500000,
            'budget_max' => 9800000,
            'follow_up_at' => $demoDate->copy()->addDays(2),
            'notes' => 'Asked for garden photos and financing details.',
            'source' => 'phone',
        ]);

        $leadThree = Lead::create([
            'property_id' => $newCairoTownhouse->id,
            'buyer_name' => 'Mona Adel',
            'buyer_email' => 'mona.adel@example.com',
            'buyer_phone' => '01013334455',
            'assigned_agent_id' => $agent->id,
            'stage' => Lead::STAGE_QUALIFIED,
            'budget_min' => 5800000,
            'budget_max' => 6800000,
            'follow_up_at' => $demoDate->copy()->addDays(3),
            'notes' => 'Looking for a family home in a gated compound.',
            'source' => 'walk-in',
        ]);

        $leadFour = Lead::create([
            'property_id' => $tenthRamadanOffice->id,
            'buyer_name' => 'Khaled Samir',
            'buyer_email' => 'khaled.samir@example.com',
            'buyer_phone' => '01014445566',
            'assigned_agent_id' => $broker->id,
            'stage' => Lead::STAGE_PROPOSAL,
            'budget_min' => 3000000,
            'budget_max' => 3600000,
            'follow_up_at' => $demoDate->copy()->addDays(4),
            'notes' => 'Wants a price proposal and fit-out timeline.',
            'source' => 'referral',
        ]);

        LeadTask::create([
            'lead_id' => $leadOne->id,
            'assigned_to_id' => $agent->id,
            'title' => 'Call Sara to confirm weekend viewing',
            'due_at' => $demoDate->copy()->addDay(),
            'completed_at' => null,
            'notes' => 'Share the brochure and highlight the balcony view.',
        ]);

        LeadTask::create([
            'lead_id' => $leadTwo->id,
            'assigned_to_id' => $agent->id,
            'title' => 'Send Maadi villa finance details',
            'due_at' => $demoDate->copy()->addDay(),
            'completed_at' => $demoDate->copy()->subHours(6),
            'notes' => 'Include estimated mortgage and villa amenities.',
        ]);

        LeadTask::create([
            'lead_id' => $leadThree->id,
            'assigned_to_id' => $agent->id,
            'title' => 'Prepare townhouse comparison sheet',
            'due_at' => $demoDate->copy()->addDays(2),
            'completed_at' => null,
            'notes' => 'Compare against similar compounds in New Cairo.',
        ]);

        LeadTask::create([
            'lead_id' => $leadFour->id,
            'assigned_to_id' => $broker->id,
            'title' => 'Draft office suite proposal',
            'due_at' => $demoDate->copy()->addDays(3),
            'completed_at' => null,
            'notes' => 'Provide fit-out and occupancy timeline.',
        ]);

        Artisan::call('cache:clear');
    }
}
