<?php

namespace Database\Factories;

use App\Models\ItineraryBlock;
use App\Models\TemplateField;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BlockFieldValue>
 */
class BlockFieldValueFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'itinerary_block_id' => ItineraryBlock::factory(),
            'template_field_id' => TemplateField::factory(),
            'value' => fake()->sentence(),
        ];
    }
}
