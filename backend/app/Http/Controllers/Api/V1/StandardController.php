<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Standard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StandardController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Standard::withCount('divisions')->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'code' => ['required', 'string', 'max:32'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $standard = Standard::create($validated);

        return response()->json(['data' => $standard], 201);
    }

    public function update(Request $request, Standard $standard): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:60'],
            'code' => ['sometimes', 'string', 'max:32'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $standard->update($validated);

        return response()->json(['data' => $standard->fresh()]);
    }

    public function destroy(Standard $standard): JsonResponse
    {
        $standard->delete();

        return response()->json(['message' => 'Standard deleted.']);
    }
}
