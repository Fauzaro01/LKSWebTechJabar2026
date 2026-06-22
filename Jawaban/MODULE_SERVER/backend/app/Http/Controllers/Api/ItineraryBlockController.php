<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ItineraryBlock\ReorderBlocksRequest;
use App\Http\Requests\ItineraryBlock\StoreItineraryBlockRequest;
use App\Http\Requests\ItineraryBlock\UpdateBlockFieldsRequest;
use App\Http\Resources\BlockFieldsUpdateResource;
use App\Http\Resources\ItineraryBlockResource;
use App\Models\BlockFieldValue;
use App\Models\Itinerary;
use App\Models\ItineraryBlock;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ItineraryBlockController extends Controller
{
    /**
     * D1: Add a new block to an itinerary, based on a block template,
     * at the given position. Existing blocks at or after that
     * position are shifted down to keep positions contiguous.
     */
    public function store(StoreItineraryBlockRequest $request, Itinerary $itinerary): JsonResponse
    {
        $this->authorize('update', $itinerary);

        $block = DB::transaction(function () use ($request, $itinerary) {
            $blockCount = $itinerary->blocks()->count();
            $position = min((int) $request->validated('position'), $blockCount + 1);

            $itinerary->blocks()
                ->where('position', '>=', $position)
                ->increment('position');

            return $itinerary->blocks()->create([
                'template_id' => $request->validated('template_id'),
                'position' => $position,
            ]);
        });

        $block->load(['template.fields', 'fieldValues']);

        return response()->json([
            'status' => 'success',
            'message' => 'Block added successful',
            'data' => new ItineraryBlockResource($block),
        ], 201);
    }

    /**
     * D2: Update the field values of a specific block on an itinerary.
     */
    public function updateFields(UpdateBlockFieldsRequest $request, Itinerary $itinerary, ItineraryBlock $block): JsonResponse
    {
        $this->authorize('update', $itinerary);
        $this->ensureBlockBelongsToItinerary($itinerary, $block);

        DB::transaction(function () use ($request, $block) {
            foreach ($request->validated('fields') as $field) {
                BlockFieldValue::updateOrCreate(
                    [
                        'itinerary_block_id' => $block->id,
                        'template_field_id' => $field['field_id'],
                    ],
                    [
                        'value' => $field['value'] ?? null,
                    ]
                );
            }
        });

        $block->load(['template.fields', 'fieldValues']);

        return response()->json([
            'status' => 'success',
            'message' => 'Block fields updated successful',
            'data' => new BlockFieldsUpdateResource($block),
        ], 200);
    }

    /**
     * D3: Reorder the blocks on an itinerary according to the given
     * ordered list of block ids.
     */
    public function reorder(ReorderBlocksRequest $request, Itinerary $itinerary): JsonResponse
    {
        $this->authorize('update', $itinerary);

        DB::transaction(function () use ($request) {
            foreach ($request->validated('blocks') as $index => $blockId) {
                ItineraryBlock::whereKey($blockId)->update(['position' => $index + 1]);
            }
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Blocks reordered successful',
        ], 200);
    }

    /**
     * D4: Remove a block from an itinerary, deleting all of its field
     * values, and renumber the remaining blocks contiguously.
     */
    public function destroy(Itinerary $itinerary, ItineraryBlock $block): JsonResponse
    {
        $this->authorize('update', $itinerary);
        $this->ensureBlockBelongsToItinerary($itinerary, $block);

        DB::transaction(function () use ($itinerary, $block) {
            $removedPosition = $block->position;
            $block->delete();

            $itinerary->blocks()
                ->where('position', '>', $removedPosition)
                ->decrement('position');
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Block removed successful',
        ], 200);
    }

    /**
     * Guard against acting on a block that exists but belongs to a
     * different itinerary than the one in the route.
     */
    private function ensureBlockBelongsToItinerary(Itinerary $itinerary, ItineraryBlock $block): void
    {
        if ($block->itinerary_id !== $itinerary->id) {
            abort(404, 'Not found');
        }
    }
}
