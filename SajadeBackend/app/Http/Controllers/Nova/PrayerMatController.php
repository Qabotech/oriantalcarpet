<?php

namespace App\Http\Controllers\Nova;

use App\Http\Controllers\Controller;
use App\Models\PrayerMat;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PrayerMatController extends Controller
{
    /**
     * Get all prayer mats with their associated images.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request)
    {
        $query = PrayerMat::with('media');

        // Filter by name
        if ($request->has('name')) {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        }

        // Filter by price range
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->input('min_price'));
        }
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->input('max_price'));
        }

        // Sort by price (asc or desc)
        if ($request->has('sort_by_price')) {
            $query->orderBy('price', $request->input('sort_by_price', 'asc'));
        }

        // Paginate the results (default to 10 items per page)
        $prayerMats = $query->paginate($request->input('per_page', 10));

        // Format the response to include media data
        $formattedPrayerMats = $prayerMats->map(function ($prayerMat) {
            return $this->formatPrayerMatResponse($prayerMat);
        });

        return response()->json([
            'data' => $formattedPrayerMats,
            'pagination' => [
                'total' => $prayerMats->total(),
                'per_page' => $prayerMats->perPage(),
                'current_page' => $prayerMats->currentPage(),
                'last_page' => $prayerMats->lastPage(),
                'from' => $prayerMats->firstItem(),
                'to' => $prayerMats->lastItem(),
            ],
        ]);
    }

    /**
     * Get a specific prayer mat by ID with its associated images.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show($id)
    {
        // Find the prayer mat by ID
        $prayerMat = PrayerMat::with('media')->find($id);

        // If the prayer mat is not found, return a 404 response
        if (!$prayerMat) {
            return response()->json(['message' => 'Prayer mat not found'], 404);
        }

        // Format the response to include media data
        $formattedPrayerMat = $this->formatPrayerMatResponse($prayerMat);

        return response()->json($formattedPrayerMat);
    }

    /**
     * Store a new prayer mat.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'logo' => 'required|string',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'stars' => 'required|array',
            'price' => 'required|numeric',
            'colors' => 'sometimes|string',
            'story' => 'nullable|string|max:2000',
            'width' => 'nullable|numeric',
            'height' => 'nullable|numeric',
            'thickness' => 'nullable|numeric',
            'images' => 'required|array',
        ]);

        $prayerMat = PrayerMat::create($request->all());
        return response()->json($prayerMat, 201);
    }

    /**
     * Update an existing prayer mat.
     *
     * @param Request $request
     * @param PrayerMat $prayerMat
     * @return JsonResponse
     */
    public function update(Request $request, PrayerMat $prayerMat)
    {
        $request->validate([
            'logo' => 'sometimes|string',
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'stars' => 'sometimes|array',
            'price' => 'sometimes|numeric',
            'colors' => 'sometimes|string',
            'story' => 'nullable|string|max:2000',
            'width' => 'nullable|numeric',
            'height' => 'nullable|numeric',
            'thickness' => 'nullable|numeric',
            'images' => 'sometimes|array',
        ]);

        $prayerMat->update($request->all());
        return response()->json($prayerMat);
    }

    /**
     * Delete a prayer mat.
     *
     * @param PrayerMat $prayerMat
     * @return JsonResponse
     */
    public function destroy(PrayerMat $prayerMat)
    {
        $prayerMat->delete();
        return response()->json(null, 204);
    }

    /**
     * Format the prayer mat response to include media data.
     *
     * @param PrayerMat $prayerMat
     * @return array
     */
    private function formatPrayerMatResponse(PrayerMat $prayerMat)
    {
        return [
            'id' => $prayerMat->id,
            'name' => $prayerMat->name,
            'description' => $prayerMat->description,
            'stars' => $prayerMat->stars,
            'price' => $prayerMat->price,
            'colors' => $prayerMat->colors,
            'story' => $prayerMat->story,
            'width' => $prayerMat->width,
            'height' => $prayerMat->height,
            'thickness' => $prayerMat->thickness,
            'images' => $prayerMat->media->map(function ($media) {
                return [
                    'id' => $media->id,
                    'file_name' => $media->file_name,
                    'url' => $media->getUrl(), // Full URL to the image
                    'thumb_url' => $media->getUrl('thumb'), // URL to the thumbnail (if conversion exists)
                ];
            }),
        ];
    }
}