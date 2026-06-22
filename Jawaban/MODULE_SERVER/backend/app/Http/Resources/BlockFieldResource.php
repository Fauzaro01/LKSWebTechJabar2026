<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Renders a TemplateField together with its filled-in value for a
 * specific itinerary block. Expects the model to have a `value`
 * attribute attached (see App\Support\BlockFieldFormatter).
 *
 * @mixin \App\Models\TemplateField
 */
class BlockFieldResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->label,
            'slug' => $this->slug,
            'type' => $this->type,
            'value' => $this->value,
        ];
    }
}
