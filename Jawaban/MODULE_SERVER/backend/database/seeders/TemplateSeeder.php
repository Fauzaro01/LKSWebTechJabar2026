<?php

namespace Database\Seeders;

use App\Models\Template;
use App\Models\TemplateField;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    /**
     * Seed the mandatory block templates defined in the spec
     * (Section C. Template Management).
     */
    public function run(): void
    {
        $templates = [
            [
                'name' => 'Trip Overview Block',
                'slug' => 'overview',
                'fields' => [
                    ['name' => 'destination', 'type' => 'text'],
                    ['name' => 'trip_dates', 'type' => 'text'],
                    ['name' => 'cover_image', 'type' => 'image'],
                ],
            ],
            [
                'name' => 'Day Plan Block',
                'slug' => 'day-plan',
                'fields' => [
                    ['name' => 'day_title', 'type' => 'text'],
                    ['name' => 'day_description', 'type' => 'text'],
                    ['name' => 'day_photo', 'type' => 'image'],
                ],
            ],
            [
                'name' => 'Activity List Block',
                'slug' => 'activities',
                'fields' => [
                    ['name' => 'title', 'type' => 'text'],
                    ['name' => 'activity_1_name', 'type' => 'text'],
                    ['name' => 'activity_1_photo', 'type' => 'image'],
                    ['name' => 'activity_2_name', 'type' => 'text'],
                    ['name' => 'activity_2_photo', 'type' => 'image'],
                ],
            ],
            [
                'name' => 'Accommodation Block',
                'slug' => 'accommodation',
                'fields' => [
                    ['name' => 'hotel_name', 'type' => 'text'],
                    ['name' => 'address', 'type' => 'text'],
                    ['name' => 'check_in', 'type' => 'text'],
                    ['name' => 'hotel_image', 'type' => 'image'],
                ],
            ],
            [
                'name' => 'Transport Block',
                'slug' => 'transport',
                'fields' => [
                    ['name' => 'mode', 'type' => 'text'],
                    ['name' => 'departure_time', 'type' => 'text'],
                    ['name' => 'route_map', 'type' => 'image'],
                ],
            ],
            [
                'name' => 'Budget Summary Block',
                'slug' => 'budget',
                'fields' => [
                    ['name' => 'total_cost', 'type' => 'text'],
                    ['name' => 'chart_image', 'type' => 'image'],
                    ['name' => 'notes', 'type' => 'text'],
                    ['name' => 'currency', 'type' => 'text'],
                ],
            ],
        ];

        foreach ($templates as $templateData) {
            $template = Template::updateOrCreate(
                ['slug' => $templateData['slug']],
                ['name' => $templateData['name']]
            );

            foreach ($templateData['fields'] as $field) {
                TemplateField::updateOrCreate(
                    ['template_id' => $template->id, 'name' => $field['name']],
                    ['type' => $field['type']]
                );
            }
        }
    }
}
