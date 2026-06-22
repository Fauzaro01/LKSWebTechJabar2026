<?php

namespace App\Http\Resources;

use App\Support\BlockFieldFormatter;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\ItineraryBlock
 */
class ItineraryBlockSummaryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'position' => $this->position,
            'template' => new TemplateSummaryResource($this->template),
            'fields' => BlockFieldResource::collection(BlockFieldFormatter::format($this->resource)),
        ];
    }
}
