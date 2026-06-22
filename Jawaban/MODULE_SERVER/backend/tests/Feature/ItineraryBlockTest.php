<?php

namespace Tests\Feature;

use App\Models\Itinerary;
use App\Models\ItineraryBlock;
use App\Models\Template;
use App\Models\TemplateField;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ItineraryBlockTest extends TestCase
{
    use RefreshDatabase;

    private function makeOverviewTemplate(): Template
    {
        $template = Template::factory()->create(['name' => 'Trip Overview Block', 'slug' => 'overview']);
        TemplateField::factory()->create(['template_id' => $template->id, 'name' => 'destination', 'type' => 'text']);
        TemplateField::factory()->create(['template_id' => $template->id, 'name' => 'cover_image', 'type' => 'image']);

        return $template;
    }

    public function test_owner_can_add_a_block_to_their_itinerary(): void
    {
        $user = User::factory()->create();
        $itinerary = Itinerary::factory()->for($user)->create(['slug' => 'my-trip']);
        $template = $this->makeOverviewTemplate();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/itineraries/my-trip/blocks', [
            'template_id' => $template->id,
            'position' => 1,
        ]);

        $response->assertCreated()
            ->assertJson([
                'status' => 'success',
                'message' => 'Block added successful',
                'data' => [
                    'itinerary_id' => $itinerary->id,
                    'template_id' => $template->id,
                    'position' => 1,
                    'template' => ['id' => $template->id, 'slug' => 'overview'],
                ],
            ])
            ->assertJsonFragment(['slug' => 'destination', 'value' => null]);

        $this->assertDatabaseHas('itinerary_blocks', ['itinerary_id' => $itinerary->id, 'template_id' => $template->id]);
    }

    public function test_adding_block_requires_valid_template_id(): void
    {
        $user = User::factory()->create();
        Itinerary::factory()->for($user)->create(['slug' => 'my-trip']);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/itineraries/my-trip/blocks', [
            'template_id' => 9999,
            'position' => 1,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['template_id']);
    }

    public function test_non_owner_cannot_add_block_to_itinerary(): void
    {
        $owner = User::factory()->create();
        Itinerary::factory()->for($owner)->create(['slug' => 'owned-trip']);
        $template = $this->makeOverviewTemplate();

        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('/api/itineraries/owned-trip/blocks', [
            'template_id' => $template->id,
            'position' => 1,
        ]);

        $response->assertStatus(403);
    }

    public function test_adding_block_shifts_existing_block_positions(): void
    {
        $user = User::factory()->create();
        $itinerary = Itinerary::factory()->for($user)->create(['slug' => 'my-trip']);
        $template = $this->makeOverviewTemplate();

        $existingBlock = ItineraryBlock::factory()->create([
            'itinerary_id' => $itinerary->id,
            'template_id' => $template->id,
            'position' => 1,
        ]);

        Sanctum::actingAs($user);

        $this->postJson('/api/itineraries/my-trip/blocks', [
            'template_id' => $template->id,
            'position' => 1,
        ])->assertCreated();

        $this->assertSame(2, $existingBlock->refresh()->position);
    }

    public function test_owner_can_update_block_field_values(): void
    {
        $user = User::factory()->create();
        $itinerary = Itinerary::factory()->for($user)->create(['slug' => 'my-trip']);
        $template = $this->makeOverviewTemplate();
        $destinationField = $template->fields()->where('name', 'destination')->first();

        $block = ItineraryBlock::factory()->create([
            'itinerary_id' => $itinerary->id,
            'template_id' => $template->id,
            'position' => 1,
        ]);

        Sanctum::actingAs($user);

        $response = $this->putJson("/api/itineraries/my-trip/blocks/{$block->id}/fields", [
            'fields' => [
                ['field_id' => $destinationField->id, 'value' => 'Kyoto & Tokyo, Japan'],
            ],
        ]);

        $response->assertOk()
            ->assertJson([
                'status' => 'success',
                'message' => 'Block fields updated successful',
                'data' => ['id' => $block->id, 'itinerary_id' => $itinerary->id, 'template_id' => $template->id],
            ])
            ->assertJsonFragment(['slug' => 'destination', 'value' => 'Kyoto & Tokyo, Japan']);

        $this->assertDatabaseHas('block_field_values', [
            'itinerary_block_id' => $block->id,
            'template_field_id' => $destinationField->id,
            'value' => 'Kyoto & Tokyo, Japan',
        ]);
    }

    public function test_updating_block_fields_rejects_field_not_belonging_to_template(): void
    {
        $user = User::factory()->create();
        $itinerary = Itinerary::factory()->for($user)->create(['slug' => 'my-trip']);
        $template = $this->makeOverviewTemplate();

        $otherTemplate = Template::factory()->create();
        $foreignField = TemplateField::factory()->create(['template_id' => $otherTemplate->id]);

        $block = ItineraryBlock::factory()->create([
            'itinerary_id' => $itinerary->id,
            'template_id' => $template->id,
            'position' => 1,
        ]);

        Sanctum::actingAs($user);

        $response = $this->putJson("/api/itineraries/my-trip/blocks/{$block->id}/fields", [
            'fields' => [
                ['field_id' => $foreignField->id, 'value' => 'should not be allowed'],
            ],
        ]);

        $response->assertStatus(422);
    }

    public function test_updating_block_from_a_different_itinerary_returns_not_found(): void
    {
        $user = User::factory()->create();
        $itineraryA = Itinerary::factory()->for($user)->create(['slug' => 'trip-a']);
        $itineraryB = Itinerary::factory()->for($user)->create(['slug' => 'trip-b']);
        $template = $this->makeOverviewTemplate();

        $blockInB = ItineraryBlock::factory()->create([
            'itinerary_id' => $itineraryB->id,
            'template_id' => $template->id,
            'position' => 1,
        ]);

        Sanctum::actingAs($user);

        $response = $this->putJson("/api/itineraries/trip-a/blocks/{$blockInB->id}/fields", [
            'fields' => [],
        ]);

        // empty fields array fails 'min:1' validation before reaching ownership check;
        // use a valid field payload instead to specifically exercise the 404 path.
        $field = $template->fields()->first();
        $response = $this->putJson("/api/itineraries/trip-a/blocks/{$blockInB->id}/fields", [
            'fields' => [['field_id' => $field->id, 'value' => 'x']],
        ]);

        $response->assertStatus(404)->assertJson(['status' => 'error', 'message' => 'Not found']);
    }

    public function test_owner_can_reorder_blocks(): void
    {
        $user = User::factory()->create();
        $itinerary = Itinerary::factory()->for($user)->create(['slug' => 'my-trip']);
        $template = $this->makeOverviewTemplate();

        $blockA = ItineraryBlock::factory()->create(['itinerary_id' => $itinerary->id, 'template_id' => $template->id, 'position' => 1]);
        $blockB = ItineraryBlock::factory()->create(['itinerary_id' => $itinerary->id, 'template_id' => $template->id, 'position' => 2]);

        Sanctum::actingAs($user);

        $response = $this->putJson('/api/itineraries/my-trip/blocks/reorder', [
            'blocks' => [$blockB->id, $blockA->id],
        ]);

        $response->assertOk()->assertJson(['status' => 'success', 'message' => 'Blocks reordered successful']);

        $this->assertSame(1, $blockB->refresh()->position);
        $this->assertSame(2, $blockA->refresh()->position);
    }

    public function test_reorder_rejects_blocks_from_another_itinerary(): void
    {
        $user = User::factory()->create();
        $itineraryA = Itinerary::factory()->for($user)->create(['slug' => 'trip-a']);
        $itineraryB = Itinerary::factory()->for($user)->create(['slug' => 'trip-b']);
        $template = $this->makeOverviewTemplate();

        $blockInA = ItineraryBlock::factory()->create(['itinerary_id' => $itineraryA->id, 'template_id' => $template->id, 'position' => 1]);
        $blockInB = ItineraryBlock::factory()->create(['itinerary_id' => $itineraryB->id, 'template_id' => $template->id, 'position' => 1]);

        Sanctum::actingAs($user);

        $response = $this->putJson('/api/itineraries/trip-a/blocks/reorder', [
            'blocks' => [$blockInB->id],
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['blocks']);
    }

    public function test_owner_can_remove_a_block(): void
    {
        $user = User::factory()->create();
        $itinerary = Itinerary::factory()->for($user)->create(['slug' => 'my-trip']);
        $template = $this->makeOverviewTemplate();

        $block = ItineraryBlock::factory()->create(['itinerary_id' => $itinerary->id, 'template_id' => $template->id, 'position' => 1]);

        Sanctum::actingAs($user);

        $response = $this->deleteJson("/api/itineraries/my-trip/blocks/{$block->id}");

        $response->assertOk()->assertJson(['status' => 'success', 'message' => 'Block removed successful']);
        $this->assertDatabaseMissing('itinerary_blocks', ['id' => $block->id]);
    }

    public function test_removing_block_renumbers_remaining_blocks(): void
    {
        $user = User::factory()->create();
        $itinerary = Itinerary::factory()->for($user)->create(['slug' => 'my-trip']);
        $template = $this->makeOverviewTemplate();

        $blockA = ItineraryBlock::factory()->create(['itinerary_id' => $itinerary->id, 'template_id' => $template->id, 'position' => 1]);
        $blockB = ItineraryBlock::factory()->create(['itinerary_id' => $itinerary->id, 'template_id' => $template->id, 'position' => 2]);
        $blockC = ItineraryBlock::factory()->create(['itinerary_id' => $itinerary->id, 'template_id' => $template->id, 'position' => 3]);

        Sanctum::actingAs($user);

        $this->deleteJson("/api/itineraries/my-trip/blocks/{$blockA->id}")->assertOk();

        $this->assertSame(1, $blockB->refresh()->position);
        $this->assertSame(2, $blockC->refresh()->position);
    }

    public function test_non_owner_cannot_remove_a_block(): void
    {
        $owner = User::factory()->create();
        $itinerary = Itinerary::factory()->for($owner)->create(['slug' => 'owned-trip']);
        $template = $this->makeOverviewTemplate();

        $block = ItineraryBlock::factory()->create(['itinerary_id' => $itinerary->id, 'template_id' => $template->id, 'position' => 1]);

        Sanctum::actingAs(User::factory()->create());

        $response = $this->deleteJson("/api/itineraries/owned-trip/blocks/{$block->id}");

        $response->assertStatus(403);
        $this->assertDatabaseHas('itinerary_blocks', ['id' => $block->id]);
    }
}
