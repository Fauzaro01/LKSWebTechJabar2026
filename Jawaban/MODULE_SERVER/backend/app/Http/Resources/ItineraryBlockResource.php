<?php

namespace App\Http\Resources;

use App\Support\BlockFieldFormatter;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\ItineraryBlock
 */
class ItineraryBlockResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'itinerary_id' => $this->itinerary_id,
            'template_id' => $this->template_id,
            'position' => $this->position,
            'template' => new TemplateSummaryResource($this->template),
            'fields' => BlockFieldResource::collection(BlockFieldFormatter::format($this->resource)),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
