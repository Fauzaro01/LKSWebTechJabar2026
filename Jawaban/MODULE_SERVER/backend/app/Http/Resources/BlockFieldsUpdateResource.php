<?php

namespace App\Http\Resources;

use App\Support\BlockFieldFormatter;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\ItineraryBlock
 */
class BlockFieldsUpdateResource extends JsonResource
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
            'fields' => BlockFieldResource::collection(BlockFieldFormatter::format($this->resource)),
        ];
    }
}
