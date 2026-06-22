<?php

namespace Tests\Feature;

use App\Models\Itinerary;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ItineraryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_itineraries(): void
    {
        $this->getJson('/api/itineraries')
            ->assertStatus(401)
            ->assertJson(['status' => 'error', 'message' => 'Unauthenticated.']);
    }

    public function test_user_can_create_an_itinerary(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/itineraries', [
            'title' => 'Japan Spring Trip',
            'slug' => 'japan-spring-trip',
            'summary' => 'A short description of this itinerary.',
        ]);

        $response->assertCreated()
            ->assertJson([
                'status' => 'success',
                'message' => 'Itinerary created successful',
                'data' => [
                    'user_id' => $user->id,
                    'title' => 'Japan Spring Trip',
                    'slug' => 'japan-spring-trip',
                    'summary' => 'A short description of this itinerary.',
                ],
            ]);

        $this->assertDatabaseHas('itineraries', ['slug' => 'japan-spring-trip', 'user_id' => $user->id]);
    }

    public function test_creating_itinerary_validates_slug_format(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('/api/itineraries', [
            'title' => 'Bad Slug Trip',
            'slug' => 'Bad Slug!',
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['slug']);
    }

    public function test_creating_itinerary_requires_unique_slug(): void
    {
        $user = User::factory()->create();
        Itinerary::factory()->for($user)->create(['slug' => 'taken-slug']);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/itineraries', [
            'title' => 'Another Trip',
            'slug' => 'taken-slug',
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['slug']);
    }

    public function test_user_only_sees_their_own_itineraries(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        Itinerary::factory()->for($user)->create();
        Itinerary::factory()->for($other)->create();

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/itineraries');

        $response->assertOk()->assertJsonCount(1, 'data.itineraries');
    }

    public function test_owner_can_view_itinerary_by_slug(): void
    {
        $user = User::factory()->create();
        $itinerary = Itinerary::factory()->for($user)->create(['slug' => 'my-trip']);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/itineraries/my-trip');

        $response->assertOk()
            ->assertJson([
                'status' => 'success',
                'message' => 'Get itinerary successful',
                'data' => ['slug' => 'my-trip'],
            ])
            ->assertJsonStructure(['data' => ['blocks']]);
    }

    public function test_non_owner_cannot_view_itinerary(): void
    {
        $owner = User::factory()->create();
        $itinerary = Itinerary::factory()->for($owner)->create(['slug' => 'private-trip']);

        Sanctum::actingAs(User::factory()->create());

        $response = $this->getJson('/api/itineraries/private-trip');

        $response->assertStatus(403)
            ->assertJson(['status' => 'error', 'message' => 'Forbidden access']);
    }

    public function test_viewing_unknown_itinerary_returns_not_found(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->getJson('/api/itineraries/does-not-exist');

        $response->assertStatus(404)
            ->assertJson(['status' => 'error', 'message' => 'Not found']);
    }

    public function test_owner_can_update_their_itinerary(): void
    {
        $user = User::factory()->create();
        $itinerary = Itinerary::factory()->for($user)->create(['slug' => 'old-slug']);

        Sanctum::actingAs($user);

        $response = $this->putJson('/api/itineraries/old-slug', [
            'title' => 'Updated Itinerary Title',
            'slug' => 'updated-itinerary-title',
        ]);

        $response->assertOk()
            ->assertJson([
                'status' => 'success',
                'message' => 'Itinerary updated successful',
                'data' => ['title' => 'Updated Itinerary Title', 'slug' => 'updated-itinerary-title'],
            ]);
    }

    public function test_non_owner_cannot_update_itinerary(): void
    {
        $owner = User::factory()->create();
        Itinerary::factory()->for($owner)->create(['slug' => 'owned-trip']);

        Sanctum::actingAs(User::factory()->create());

        $response = $this->putJson('/api/itineraries/owned-trip', ['title' => 'Hacked']);

        $response->assertStatus(403);
    }

    public function test_owner_can_delete_their_itinerary(): void
    {
        $user = User::factory()->create();
        $itinerary = Itinerary::factory()->for($user)->create(['slug' => 'to-delete']);

        Sanctum::actingAs($user);

        $response = $this->deleteJson('/api/itineraries/to-delete');

        $response->assertOk()
            ->assertJson(['status' => 'success', 'message' => 'Itinerary deleted successful']);

        $this->assertDatabaseMissing('itineraries', ['id' => $itinerary->id]);
    }

    public function test_non_owner_cannot_delete_itinerary(): void
    {
        $owner = User::factory()->create();
        $itinerary = Itinerary::factory()->for($owner)->create(['slug' => 'protected-trip']);

        Sanctum::actingAs(User::factory()->create());

        $response = $this->deleteJson('/api/itineraries/protected-trip');

        $response->assertStatus(403);
        $this->assertDatabaseHas('itineraries', ['id' => $itinerary->id]);
    }
}
