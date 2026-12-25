<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\School;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SchoolController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $schools = School::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->string('search');
                $q->where('name', 'like', "%{$s}%")->orWhere('code', 'like', "%{$s}%");
            })
            ->orderBy('name')
            ->paginate($request->integer('per_page', 15));

        return response()->json($schools);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:32', 'unique:schools,code'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'subscription_plan' => ['nullable', 'string', 'max:50'],
            'opening_time' => ['nullable', 'date_format:H:i:s'],
            'late_grace_minutes' => ['nullable', 'integer', 'min:0', 'max:120'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::lower($validated['code']);
        $school = School::create($validated);

        return response()->json(['data' => $school], 201);
    }

    public function show(School $school): JsonResponse
    {
        return response()->json(['data' => $school->load('academicYears')]);
    }

    public function update(Request $request, School $school): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'subscription_plan' => ['sometimes', 'string', 'max:50'],
            'opening_time' => ['sometimes', 'date_format:H:i:s'],
            'late_grace_minutes' => ['sometimes', 'integer', 'min:0', 'max:120'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $school->update($validated);

        return response()->json(['data' => $school->fresh()]);
    }

    public function destroy(School $school): JsonResponse
    {
        $school->delete();

        return response()->json(['message' => 'School deleted successfully.']);
    }
}
