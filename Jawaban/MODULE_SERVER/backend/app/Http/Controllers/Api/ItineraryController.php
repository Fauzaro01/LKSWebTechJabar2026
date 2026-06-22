<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Itinerary\StoreItineraryRequest;
use App\Http\Requests\Itinerary\UpdateItineraryRequest;
use App\Http\Resources\ItineraryDetailResource;
use App\Http\Resources\ItineraryResource;
use App\Models\Itinerary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItineraryController extends Controller
{
    /**
     * B2: List all itineraries owned by the authenticated user.
     */
    public function index(Request $request): JsonResponse
    {
        $itineraries = $request->user()->itineraries()->latest()->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Get all itineraries successful',
            'data' => [
                'itineraries' => ItineraryResource::collection($itineraries),
            ],
        ], 200);
    }

    /**
     * B1: Create a new itinerary owned by the authenticated user.
     */
    public function store(StoreItineraryRequest $request): JsonResponse
    {
        $itinerary = $request->user()->itineraries()->create($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Itinerary created successful',
            'data' => new ItineraryResource($itinerary),
        ], 201);
    }

    /**
     * B3: Get a specific itinerary by slug, including its blocks
     * and field values. Only the owner may view it.
     */
    public function show(Request $request, Itinerary $itinerary): JsonResponse
    {
        $this->authorize('view', $itinerary);

        $itinerary->load(['blocks.template.fields', 'blocks.fieldValues']);

        return response()->json([
            'status' => 'success',
            'message' => 'Get itinerary successful',
            'data' => new ItineraryDetailResource($itinerary),
        ], 200);
    }

    /**
     * B4: Update an itinerary owned by the authenticated user.
     */
    public function update(UpdateItineraryRequest $request, Itinerary $itinerary): JsonResponse
    {
        $this->authorize('update', $itinerary);

        $itinerary->update($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Itinerary updated successful',
            'data' => new ItineraryResource($itinerary),
        ], 200);
    }

    /**
     * B5: Delete an itinerary owned by the authenticated user. This
     * cascades to remove all associated blocks and field values.
     */
    public function destroy(Request $request, Itinerary $itinerary): JsonResponse
    {
        $this->authorize('delete', $itinerary);

        $itinerary->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Itinerary deleted successful',
        ], 200);
    }
}
