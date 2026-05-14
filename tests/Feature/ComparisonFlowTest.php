<?php

namespace Tests\Feature;

use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ComparisonFlowTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function property_cards_link_to_the_property_detail_page(): void
    {
        $property = Property::factory()->create([
            'title' => 'Clickable Listing',
            'slug' => 'clickable-listing',
        ]);

        $response = $this->get(route('properties.list'));

        $response->assertOk();
        $response->assertSee(route('properties.list', $property), false);
    }

    #[Test]
    public function compare_button_persists_the_property_in_the_session(): void
    {
        $property = Property::factory()->create([
            'title' => 'Comparison Listing',
            'slug' => 'comparison-listing',
        ]);

        $response = $this->post(route('comparison.edit', $property));

        $response->assertRedirect(route('comparison.list'));
        $response->assertSessionHas('comparison_property_ids', [(string) $property->id]);

        $this
            ->withSession(['comparison_property_ids' => [(string) $property->id]])
            ->get(route('comparison.list'))
            ->assertOk()
            ->assertSee('Comparison Listing');
    }
}
