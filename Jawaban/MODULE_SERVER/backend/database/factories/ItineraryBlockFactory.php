<?php

namespace Database\Factories;

use App\Models\Itinerary;
use App\Models\Template;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ItineraryBlock>
 */
class ItineraryBlockFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'itinerary_id' => Itinerary::factory(),
            'template_id' => Template::factory(),
            'position' => 1,
        ];
    }
}
