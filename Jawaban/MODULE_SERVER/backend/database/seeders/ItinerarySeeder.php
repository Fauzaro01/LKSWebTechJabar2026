<?php

namespace Database\Seeders;

use App\Models\BlockFieldValue;
use App\Models\Itinerary;
use App\Models\Template;
use App\Models\User;
use Illuminate\Database\Seeder;

class ItinerarySeeder extends Seeder
{
    /**
     * Seed three demo itineraries (one per demo user), each composed
     * of all six block templates filled with sample trip content.
     * Image fields point at the sample assets shipped under
     * storage/app/public/images/{destination}/*.
     */
    public function run(): void
    {
        $trips = [
            [
                'email' => 'john.doe@gmail.com',
                'title' => 'Japan Summer Trip',
                'slug' => 'japan-summer-trip',
                'summary' => 'A beautiful summer journey through Tokyo and Kyoto.',
                'asset_dir' => 'japan',
                'destination' => 'Kyoto & Tokyo, Japan',
                'trip_dates' => 'April 10 - April 17, 2026',
                'day_title' => 'Day 1: Arrival & Temple Exploration',
                'day_description' => 'Arrive at Tokyo and check local historic temples.',
                'activities_title' => 'Top Activities of the Day',
                'activity_1_name' => 'Shibuya Crossing Walk',
                'activity_2_name' => 'Traditional Ramen Tasting',
                'hotel_name' => 'Grand Hyatt Tokyo',
                'address' => '6-10-3 Roppongi, Minato City, Tokyo',
                'check_in' => '15:00 PM',
                'mode' => 'Shinkansen Bullet Train',
                'departure_time' => '08:30 AM',
                'total_cost' => '150000',
                'notes' => 'Includes all bullet train passes and resort bookings.',
                'currency' => 'JPY',
            ],
            [
                'email' => 'richard.roe@gmail.com',
                'title' => 'Bali Summer Escape',
                'slug' => 'bali-summer-escape',
                'summary' => 'A relaxing summer retreat through Ubud and Nusa Dua.',
                'asset_dir' => 'bali',
                'destination' => 'Bali, Indonesia',
                'trip_dates' => 'July 15 - July 22, 2026',
                'day_title' => 'Day 1: Arrival & Ubud Exploration',
                'day_description' => 'Arrive in Bali and head to Ubud to explore rice terraces and ancient temples.',
                'activities_title' => 'Best Activities in Bali',
                'activity_1_name' => 'Tanah Lot Temple Visit',
                'activity_2_name' => 'Tegalalang Rice Terrace Trek',
                'hotel_name' => 'The Mulia Bali',
                'address' => 'Jl. Raya Nusa Dua Selatan, Sawangan, Nusa Dua, Bali',
                'check_in' => '14:00 PM',
                'mode' => 'Private Shuttle Bus',
                'departure_time' => '10:00 AM',
                'total_cost' => '12000000',
                'notes' => 'Includes all villa bookings and guided tours.',
                'currency' => 'IDR',
            ],
            [
                'email' => 'jane.poe@gmail.com',
                'title' => 'Paris Winter Getaway',
                'slug' => 'paris-winter-getaway',
                'summary' => 'A romantic winter trip to the City of Light.',
                'asset_dir' => 'paris',
                'destination' => 'Paris, France',
                'trip_dates' => 'December 20 - December 27, 2026',
                'day_title' => 'Day 1: Arrival & Eiffel Tower',
                'day_description' => 'Arrive in Paris and enjoy the iconic Eiffel Tower at night.',
                'activities_title' => 'Top Paris Activities',
                'activity_1_name' => 'Louvre Museum Tour',
                'activity_2_name' => 'Seine River Cruise',
                'hotel_name' => 'Le Meurice',
                'address' => '228 Rue de Rivoli, 75001 Paris, France',
                'check_in' => '15:00 PM',
                'mode' => 'Eurostar Train',
                'departure_time' => '09:00 AM',
                'total_cost' => '5000',
                'notes' => 'Includes museum passes and guided city tour.',
                'currency' => 'EUR',
            ],
        ];

        $templates = Template::with('fields')->get()->keyBy('slug');

        foreach ($trips as $trip) {
            $user = User::where('email', $trip['email'])->first();

            if (! $user) {
                continue;
            }

            $itinerary = Itinerary::updateOrCreate(
                ['slug' => $trip['slug']],
                [
                    'title' => $trip['title'],
                    'summary' => $trip['summary'],
                    'user_id' => $user->id,
                ]
            );

            $values = $this->valuesFor($trip);

            $position = 1;
            foreach (['overview', 'day-plan', 'activities', 'accommodation', 'transport', 'budget'] as $templateSlug) {
                $template = $templates->get($templateSlug);

                if (! $template) {
                    continue;
                }

                $block = $itinerary->blocks()->updateOrCreate(
                    ['template_id' => $template->id],
                    ['position' => $position]
                );

                foreach ($template->fields as $field) {
                    if (! array_key_exists($field->name, $values)) {
                        continue;
                    }

                    BlockFieldValue::updateOrCreate(
                        [
                            'itinerary_block_id' => $block->id,
                            'template_field_id' => $field->id,
                        ],
                        ['value' => $values[$field->name]]
                    );
                }

                $position++;
            }
        }
    }

    /**
     * Map every known template field name to its seed value for a
     * given trip, including resolved storage URLs for image fields.
     *
     * @param  array<string, string>  $trip
     * @return array<string, string>
     */
    private function valuesFor(array $trip): array
    {
        $asset = fn (string $file) => url("/api/images/{$trip['asset_dir']}/{$file}");

        return [
            'destination' => $trip['destination'],
            'trip_dates' => $trip['trip_dates'],
            'cover_image' => $asset('cover_image.jpeg'),
            'day_title' => $trip['day_title'],
            'day_description' => $trip['day_description'],
            'day_photo' => $asset('day_photo.jpeg'),
            'title' => $trip['activities_title'],
            'activity_1_name' => $trip['activity_1_name'],
            'activity_1_photo' => $asset('activity_1_photo.jpeg'),
            'activity_2_name' => $trip['activity_2_name'],
            'activity_2_photo' => $asset('activity_2_photo.jpeg'),
            'hotel_name' => $trip['hotel_name'],
            'address' => $trip['address'],
            'check_in' => $trip['check_in'],
            'hotel_image' => $asset('hotel_image.jpeg'),
            'mode' => $trip['mode'],
            'departure_time' => $trip['departure_time'],
            'route_map' => $asset('route_map.jpeg'),
            'total_cost' => $trip['total_cost'],
            'chart_image' => $asset('chart_image.jpeg'),
            'notes' => $trip['notes'],
            'currency' => $trip['currency'],
        ];
    }
}
