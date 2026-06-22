<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImageController extends Controller
{
    /**
     * Serve a sample image asset bundled with the demo seed data.
     * Not part of the documented Phase 1 contract — purely a
     * convenience so seeded image field values resolve to a real
     * file, matching the URL convention used in the reference
     * dataset (http://host/api/images/{folder}/{file}).
     */
    public function show(string $folder, string $file): StreamedResponse|Response
    {
        $path = "images/{$folder}/{$file}";

        if (! Storage::disk('public')->exists($path)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Not found',
            ], 404);
        }

        return Storage::disk('public')->response($path);
    }
}
