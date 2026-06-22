<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TemplateResource;
use App\Models\Template;
use Illuminate\Http\JsonResponse;

class TemplateController extends Controller
{
    /**
     * C1: List all available block templates including their fields.
     */
    public function index(): JsonResponse
    {
        $templates = Template::with('fields')->orderBy('id')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Get all templates successful',
            'data' => [
                'templates' => TemplateResource::collection($templates),
            ],
        ], 200);
    }

    /**
     * C2: Get a specific template including all of its fields.
     */
    public function show(Template $template): JsonResponse
    {
        $template->load('fields');

        return response()->json([
            'status' => 'success',
            'message' => 'Get template successful',
            'data' => new TemplateResource($template),
        ], 200);
    }
}
