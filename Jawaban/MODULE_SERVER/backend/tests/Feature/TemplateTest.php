<?php

namespace Tests\Feature;

use App\Models\Template;
use App\Models\TemplateField;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TemplateTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_list_templates(): void
    {
        $this->getJson('/api/templates')->assertStatus(401);
    }

    public function test_authenticated_user_can_list_all_templates_with_fields(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $template = Template::factory()->create(['name' => 'Trip Overview Block', 'slug' => 'overview']);
        TemplateField::factory()->create(['template_id' => $template->id, 'name' => 'destination', 'type' => 'text']);
        TemplateField::factory()->create(['template_id' => $template->id, 'name' => 'cover_image', 'type' => 'image']);

        $response = $this->getJson('/api/templates');

        $response->assertOk()
            ->assertJson(['status' => 'success', 'message' => 'Get all templates successful'])
            ->assertJsonStructure([
                'data' => ['templates' => [['id', 'name', 'slug', 'fields']]],
            ]);

        $response->assertJsonFragment(['name' => 'Destination', 'slug' => 'destination', 'type' => 'text']);
        $response->assertJsonFragment(['name' => 'Cover Image', 'slug' => 'cover_image', 'type' => 'image']);
    }

    public function test_authenticated_user_can_get_a_single_template_by_slug(): void
    {
        Sanctum::actingAs(User::factory()->create());

        Template::factory()->create(['name' => 'Transport Block', 'slug' => 'transport']);

        $response = $this->getJson('/api/templates/transport');

        $response->assertOk()
            ->assertJson([
                'status' => 'success',
                'message' => 'Get template successful',
                'data' => ['name' => 'Transport Block', 'slug' => 'transport'],
            ]);
    }

    public function test_getting_unknown_template_returns_not_found(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->getJson('/api/templates/does-not-exist');

        $response->assertStatus(404)->assertJson(['status' => 'error', 'message' => 'Not found']);
    }
}
